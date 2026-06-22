# AGENT.md — SKN Superapp (HRIS MVP)

> Konteks & aturan kerja untuk AI coding agent (Antigravity).
> **Baca file ini sebelum menulis/mengubah kode apa pun.** File ini adalah satu-satunya sumber kebenaran untuk konvensi, business rule, dan urutan build.

---

## 1. Project Overview

**Nama:** SKN Superapp — HRIS / Portal SDM berbasis web.
**Klien (fiktif):** PT Surya Komponen Nusantara — manufaktur komponen otomotif & elektronik, ±1.200 karyawan (produksi shift + kantoran).
**Misi:** Satu portal RBAC yang menyatukan kehadiran, pengajuan, penggajian, penugasan, pengumuman, dan kelas jabatan — dengan verifikasi wajah pada absensi — ter-deploy publik.
**Konteks:** MVP hackathon, batas 24 jam, harus ada commit history logis & deploy publik.

**Prinsip utama:** *Tidak ada fitur berdiri sendiri.* Data mengalir berjenjang: Kelas Jabatan → Gaji Pokok → (+ Lembur disetujui, − Potongan dari absensi) → Take-Home Pay → Dashboard. Setiap fitur HARUS terhubung ke rantai ini.

---

## 2. Arsitektur Sistem (2 service)

```
┌─────────────────────────────┐        HTTPS (JSON)         ┌──────────────────────────────┐
│  LARAVEL MONOLITH (web app)  │  ───────────────────────►  │  AI SERVICE (FastAPI)          │
│  Laravel 12 + Livewire 3     │   POST /embed  {image}     │  InsightFace buffalo_l (ONNX)  │
│  RBAC, CRUD, absensi,        │  ◄───────────────────────  │  return: embedding 512-d       │
│  payroll, dashboard          │   {embedding: [...512]}    │  Deploy: Hugging Face Spaces   │
│  Deploy: Laravel Cloud       │                            │  (Docker SDK)                  │
└─────────────────────────────┘                            └──────────────────────────────┘
        │                                                            
        ▼ Postgres (Neon)   ▼ Object storage (Cloudflare R2)
```

**Pembagian tanggung jawab:**
- **Laravel** = seluruh business logic, RBAC, DB, UI, dan **perhitungan cosine similarity** (bandingkan 2 embedding 512-d). Laravel TIDAK menjalankan model ML.
- **FastAPI di Hugging Face Spaces** = HANYA ekstraksi embedding wajah (deteksi + align + embed via InsightFace buffalo_l). Stateless. Tidak menyimpan data.
- Cosine similarity sengaja dihitung di Laravel agar AI service tetap stateless & ringan, dan agar embedding referensi tidak perlu dikirim bolak-balik.

---

## 3. Tech Stack (TERKUNCI — jangan ganti tanpa instruksi eksplisit)

| Layer | Pilihan | Catatan |
|---|---|---|
| Full-stack framework | **Laravel 12 + Livewire 3 (+ Volt)** | Versi stabil terbaru. Monolith. JANGAN bikin REST API + SPA terpisah. Render server-side. |
| Auth scaffolding & RBAC | **Laravel 12 Livewire Starter Kit + `spatie/laravel-permission`** (fallback: Breeze) | Starter kit resmi L12 (Livewire + Volt + Flux UI). 3 role: `pegawai`, `hrd`, `keuangan`. |
| Database | **PostgreSQL (Neon serverless)** | Pakai pooled connection string (`-pooler`) di `.env`. |
| **AI Face Recognition** | **FastAPI + InsightFace `buffalo_l` (ONNX runtime), deploy di Hugging Face Spaces (Docker SDK)** | Endpoint `/embed` → embedding **512-d**. Pakai `app.prepare(ctx_id=-1)` (CPU). Cosine similarity dihitung di Laravel. |
| File storage | **Cloudflare R2** | S3-compatible. Driver `s3` Laravel, ganti endpoint. Untuk foto referensi wajah & lampiran sakit. |
| Charts | **Chart.js** (via CDN) | Untuk dashboard. |
| PDF | **`barryvdh/laravel-dompdf`** | Untuk slip gaji. |
| Deployment (web) | **Laravel Cloud** (utama) / **Railway** (cadangan) | Zero-config, auto-deploy dari GitHub. Deploy lebih awal, bukan di akhir. |
| Deployment (AI) | **Hugging Face Spaces** (Docker) | Service Python terpisah, repo sendiri. URL endpoint disimpan di `.env` Laravel (`FACE_API_URL`). |

**Aturan stack:**
- Dua service yang dideploy: PHP (Laravel) + Python (FastAPI di HF Spaces). Web app TIDAK memuat model ML.
- Semua data di DB, **TIDAK ADA hardcoded** (syarat non-fungsional soal).
- Akurasi sempurna BUKAN syarat — yang dinilai keberadaan & kewajaran alur (sesuai soal).

---

## 4. AI Service — FastAPI + InsightFace buffalo_l (Hugging Face Spaces)

**Tujuan:** terima gambar wajah, kembalikan embedding 512-d. Stateless.

**Struktur repo Space (Docker SDK):**
```
/ (HF Space repo)
├── Dockerfile
├── requirements.txt        # fastapi, uvicorn, insightface, onnxruntime, numpy, opencv-python-headless, pillow, python-multipart
├── app.py                  # FastAPI app
└── README.md               # WAJIB ada YAML header: sdk: docker, app_port: 7860
```

**Kontrak endpoint:**
- `GET /health` → `{"status":"ok"}` (untuk cek liveness).
- `POST /embed` → body: `{"image": "<base64>"}` ATAU multipart file. Response:
  ```json
  { "ok": true, "face_found": true, "embedding": [/* 512 float */], "det_score": 0.93 }
  ```
  Jika tidak ada wajah: `{"ok": true, "face_found": false}` (HTTP 200, jangan 500).

**Aturan implementasi AI service:**
- Inisialisasi model SEKALI saat startup: `FaceAnalysis(name="buffalo_l")` lalu `app.prepare(ctx_id=-1, det_size=(640,640))` (CPU — HF Spaces free tier tanpa GPU).
- Ambil **satu wajah** dengan `det_score` tertinggi; kembalikan `face.normed_embedding` (sudah ternormalisasi → cosine = dot product).
- Set `app_port: 7860` di README Space; `uvicorn app:app --host 0.0.0.0 --port 7860`.
- Amankan endpoint dengan header token sederhana (`X-API-Key`) yang dicocokkan ke env Space; Laravel kirim token yang sama. JANGAN buka endpoint tanpa proteksi.
- Pertimbangkan cold start HF Space (bisa lambat saat sleep) — Laravel harus tangani timeout & retry (lihat §9).

---

## 5. Role & RBAC (3 peran)

| Role | Boleh BUAT | Boleh LIHAT | Boleh PUTUSKAN |
|---|---|---|---|
| `pegawai` | Absensi, Pengajuan (cuti/sakit/lembur) | Komponen gaji sendiri, status pengajuan, penugasan, pengumuman | hanya data dirinya |
| `hrd` | Pegawai, Kelas Jabatan, Penugasan, Pengumuman | Semua absensi & pengajuan, Dashboard HRD | **Verifikasi pengajuan (setuju/tolak)**, koreksi absensi |
| `keuangan` | Komponen gaji, tarif lembur, potongan | Rekap kehadiran (read-only), Dashboard Keuangan | **Set nominal gaji & potongan**, finalisasi THP |

**Aturan akses:**
- Gunakan middleware `role:` dari spatie pada setiap route/komponen.
- HRD memutuskan kebenaran kehadiran & pengajuan. Keuangan memutuskan angka uang. Pegawai hanya memicu data. JANGAN ada peran yang menggarap dua domain.
- Seed 3 akun demo (1 tiap peran) — kredensial WAJIB ditulis di README.

---

## 6. Business Flow (urutan wajib)

```
TAHAP 0  HRD buat Kelas Jabatan → daftar Pegawai (NIK, nama, foto referensi wajah,
         departemen, kelas, lokasi kerja). Foto referensi dikirim ke AI service →
         embedding 512-d disimpan di employees.face_embedding
TAHAP 1  Pegawai login → Absensi: [GPS dalam radius] + [verifikasi wajah live]
         → status: TEPAT WAKTU / TERLAMBAT / TUGAS LUAR
TAHAP 2  Pegawai ajukan Cuti / Sakit (lampiran) / Lembur (jam) → status PENDING
TAHAP 3  HRD verifikasi → DISETUJUI / DITOLAK   (GATE wajib)
TAHAP 4  Keuangan: THP = Gaji Pokok + Honor Lembur(disetujui) − Potongan
TAHAP 5  Dashboard HRD (rekap hadir/izin/cuti/tugas luar) + Dashboard Keuangan
         (total gaji pokok + total honor lembur + komposisi beban) — real-time
```

**GATE KRITIS (Tahap 3):** Lembur yang BELUM disetujui HRD **TIDAK BOLEH** masuk hitungan Keuangan. Ini syarat eksplisit. Jangan pernah hitung honor lembur dari pengajuan berstatus `PENDING`/`DITOLAK`.

---

## 7. Rantai Data 3-Lapis (jantung penilaian)

- **Rantai A — Kelas Jabatan → Gaji Pokok:** gaji pokok pegawai mengacu rentang kelas jabatannya. Satu sumber kebenaran; ubah kelas → gaji & THP ikut berubah.
- **Rantai B — Absensi → Potongan + Rekap:** status `TERLAMBAT` terakumulasi jadi potongan; semua status teragregasi ke Dashboard HRD.
- **Rantai C — Lembur disetujui → Honor Lembur:** hanya lembur `DISETUJUI` yang dihitung.

**Konvergensi:**
```
THP = Gaji Pokok (A)
    + Honor Lembur (C)
    − Potongan keterlambatan (B)
    − Potongan tetap (BPJS Kesehatan + BPJS TK + PPh21 + pinjaman)
```

---

## 8. Rumus Penggajian (kunci angka)

- **Upah per jam (lembur):** `upah_per_jam = (1/173) × gaji_sebulan`
- **Honor lembur:** `honor = jam_lembur_disetujui × upah_per_jam × pengali`
  - `pengali` default `1.5` (boleh `2.0`); jadikan field konfigurasi Keuangan.
- **Potongan keterlambatan:** rule sederhana berbasis akumulasi menit/episode telat — nominal/aturan di-set Keuangan, jangan hardcoded.
- **Ambang keterlambatan & radius geofencing:** ditentukan peserta — simpan sebagai config, tulis di README.

> Semua angka harus dapat ditelusuri ke sumbernya (kelas jabatan, absensi, pengajuan disetujui). Tidak boleh angka "muncul dari mana-mana".

---

## 9. Skema DB (panduan tabel inti)

Gunakan migration Laravel. Nama tabel saran:

- `users` — auth (relasi ke employee), kolom role via spatie.
- `roles`, `permissions`, `model_has_roles` — dari spatie.
- `job_classes` — kelas jabatan: nama, `min_salary`, `max_salary`, tunjangan.
- `employees` — `nik`, `name`, `department`, `job_class_id`, `work_location` (lat/lng + radius), `status`, **`face_embedding` (JSON / vector 512-float dari buffalo_l)**, `ref_photo_url`.
- `attendances` — `employee_id`, `date`, `check_in`, `check_out`, `lat`, `lng`, `status` (TEPAT_WAKTU/TERLAMBAT/TUGAS_LUAR), **`face_similarity` (cosine score)**, `is_anomaly`.
- `leaves` — pengajuan cuti/sakit: `type`, `start_date`, `end_date`, `reason`, `attachment_url`, `status` (PENDING/DISETUJUI/DITOLAK), `verified_by`, `verified_at`.
- `overtimes` — `employee_id`, `date`, `start_time`, `end_time`, `hours`, `status`, `verified_by`, `verified_at`.
- `salary_components` — per pegawai/periode: gaji pokok, tunjangan, potongan-potongan (BPJS, PPh21, telat, pinjaman).
- `payrolls` — hasil kalkulasi per pegawai per periode: `base_salary`, `overtime_pay`, `deductions`, `take_home_pay`, `status` (DRAFT/FINAL).
- `assignments` (penugasan) & `announcements` (pengumuman).
- `audit_logs` (opsional bonus) — actor, action, entity, before/after, timestamp.

> `face_embedding` boleh disimpan sebagai kolom JSON (array 512 float). Jika ingin lebih rapi, aktifkan ekstensi `pgvector` di Neon dan pakai tipe `vector(512)` + operator cosine bawaan — opsional, jangan jadi blocker.

---

## 10. State Machine (status — jangan dilanggar)

- **Absensi:** `Belum Absen → (GPS+wajah OK) → TEPAT_WAKTU | TERLAMBAT | TUGAS_LUAR`; gagal → ulang.
- **Pengajuan:** `PENDING → DISETUJUI | DITOLAK`. Hanya `DISETUJUI` berdampak ke gaji.
- **Penggajian:** `DRAFT (auto) → FINAL (Keuangan finalisasi) → slip PDF terbit`.

Status hanya maju, tidak mundur sembarangan. Catat siapa & kapan setiap perubahan status (untuk integritas & audit).

---

## 11. Alur & Aturan Face Recognition (InsightFace buffalo_l)

**Alur registrasi (HRD daftar pegawai):**
1. HRD upload foto referensi → Laravel simpan foto ke R2.
2. Laravel kirim gambar ke `FACE_API_URL/embed` (FastAPI di HF Spaces) → terima embedding 512-d.
3. Simpan embedding ke `employees.face_embedding`. Jika `face_found=false`, tolak & minta foto ulang.

**Alur absensi (Pegawai):**
1. Browser ambil frame webcam (lihat §12) → kirim base64 ke Laravel (via Livewire).
2. Laravel kirim frame ke `FACE_API_URL/embed` → terima embedding live 512-d.
3. **Laravel hitung cosine similarity** antara embedding live vs `employees.face_embedding`:
   ```
   cosine = dot(live, ref)          // buffalo_l normed_embedding → norm = 1
   match  = cosine >= THRESHOLD
   ```
4. Threshold default **`0.40`** (rentang wajar 0.35–0.50; jadikan config). Simpan `cosine` ke `attendances.face_similarity`.
5. Tampilkan skor ke user: `similarity_persen = round(cosine * 100)`.

**Aturan teknis:**
- Embedding referensi & live SAMA-SAMA dari buffalo_l (jangan campur model lain) agar dimensi & distribusi konsisten.
- Tangani kegagalan AI service dengan anggun: timeout (mis. 15s), retry 1×, dan pesan jelas "Server verifikasi wajah sedang bangun, coba lagi" (cold start HF). JANGAN biarkan exception mentah ke user.
- JANGAN simpan foto wajah live permanen kecuali untuk bukti absen (kebijakan retensi tulis di README).
- Cosine similarity & threshold ada di Laravel, BUKAN di AI service.

---

## 12. UX Rules — Halaman Absensi (blue-collar, < 5 detik)

- **Capture cepat:** ambil 1 frame webcam beresolusi sedang (mis. 480×480, JPEG quality ~0.7) untuk dikirim — kecil agar upload cepat di HP murah & jaringan pabrik.
- **Auto-capture saat siap:** begitu GPS lock di radius, otomatis jepret + submit (tanpa tombol manual berkali-kali). Feedback: lingkaran hijau + `navigator.vibrate(200)` + bunyi.
- **Traffic-light state:** indikator full-width berbasis warna (🔴 posisikan wajah → 🟡 mengirim & memverifikasi → 🟢 berhasil). Font besar, kontras tinggi (silau pabrik).
- **Pre-warm paralel:** saat halaman dibuka, nyalakan kamera + mulai `geolocation.watchPosition` bersamaan, agar saat HP diangkat semua siap.
- **Loading state jelas** selama menunggu balasan AI service (round-trip ke HF), supaya user tidak menjepret berulang. Disable tombol saat request berjalan.
- Responsif/mobile-first wajib.

> Deteksi & embedding dilakukan di server (HF Spaces), jadi HP user hanya capture + upload → ringan. Trade-off: ada latensi jaringan; tutupi dengan loading state & pre-warm.

---

## 13. Fitur Bonus (kerjakan HANYA setelah 8 fitur wajib 100%)

Prioritas (effort rendah, dampak demo tinggi):
1. **Ekspor slip gaji PDF** (DomPDF) — kop perusahaan, rincian Gaji Pokok + Honor Lembur − Potongan = THP.
2. **Anomaly detection absensi** (rule-based) — flag absen di luar radius / jam tak wajar / lompatan lokasi → badge merah di Dashboard HRD; set `attendances.is_anomaly`.

Skip dulu: notifikasi, audit log UI, grafik tren tambahan (kecuali sisa waktu).

---

## 14. Konvensi Koding

- **Bahasa kode/komentar:** Inggris untuk identifier; label UI boleh Bahasa Indonesia.
- **Style:** Laravel Pint (PSR-12) untuk PHP; ikuti PEP8 + `black` untuk Python AI service. Jalankan formatter sebelum commit.
- **Komponen:** Livewire untuk semua interaksi; Blade components untuk UI reusable.
- **Validasi:** Form Request / Livewire rules — jangan percaya input client.
- **HTTP ke AI service:** pakai `Http::timeout()->retry()` Laravel; simpan `FACE_API_URL` & `FACE_API_KEY` di `.env` (jangan hardcode).
- **Jangan hardcode** nilai bisnis (gaji, radius, ambang telat, tarif, threshold wajah) — semua dari DB/config.
- **Money:** simpan sebagai integer (rupiah) atau decimal(15,2) — konsisten, hindari float untuk uang.
- **Timezone:** `Asia/Jakarta`. Gunakan Carbon, hindari manipulasi tanggal manual.
- **Seeder:** `EmployeeFactory` untuk 1.200 pegawai + absensi/lembur dummy realistis (untuk menghidupkan dashboard). Untuk dummy, embedding boleh diisi vektor acak/placeholder — JANGAN panggil AI service 1.200×.

---

## 15. Git & Deploy Discipline

- Commit kecil & sering (target 25–40 commit) dengan pesan jelas: `feat:`, `fix:`, `chore:`, `seed:`.
- **Dua repo / dua deploy:** (a) Laravel → Laravel Cloud; (b) FastAPI → Hugging Face Space. Deploy keduanya lebih awal (hello-world) lalu auto-update.
- Verifikasi `FACE_API_URL` Space hidup (`/health`) sebelum integrasi absensi.
- **Code freeze 1 jam sebelum deadline** — hanya bugfix kritis & deploy final.
- README WAJIB: cara menjalankan (Laravel + cara deploy Space), daftar teknologi, daftar asumsi (rumus, ambang, radius, threshold wajah), akun demo tiap peran, URL deploy web + URL Space.

---

## 16. Urutan Build (prioritas eksekusi)

1. Setup Laravel 12 (Livewire Starter Kit) + spatie + Git + deploy kosong.
2. **Bootstrap AI service:** FastAPI `/health` + `/embed` (buffalo_l) → deploy ke HF Space → tes `/embed` dengan 1 foto.
3. Schema DB (semua migration) + 3 akun demo.
4. Auth + RBAC + redirect per-role.
5. CRUD Kelas Jabatan → CRUD Pegawai (Rantai A aktif).
6. Registrasi pegawai panggil `/embed` → simpan `face_embedding`.
7. Absensi: geofencing + capture webcam → kirim ke AI service → cosine match → status (fitur AI wajib).
8. Pengajuan + verifikasi HRD (gate Tahap 3).
9. Engine penggajian → THP (Rantai B+C lengkap).
10. Dashboard HRD + Keuangan + Chart.js.
11. Seed 1.200 pegawai (setelah penggajian benar; embedding placeholder).
12. Bonus: slip PDF, anomaly detection.
13. README + polish + code freeze + rehearsal demo.

---

## 17. Design System (UI/UX — WAJIB dipatuhi)

> Vibe: **Modern Clean + Soft Minimal** (perpaduan Apple Health × Linear.app). Estetika kelas atas TAPI *grandma-proof usability*. Implementasi via Tailwind. Setiap layar HARUS konsisten dengan token di bawah.

### 17.1 Color Tokens (HEX presisi — jangan improvisasi warna)

```css
:root {
  --brand-600:#0E7C86;  /* Primary teal: tombol, link, active state */
  --brand-700:#0A5E66;  /* Hover/pressed */
  --brand-50: #E6F4F5;  /* Tint: chip aktif, highlight lembut */
  --ink-700:  #1E2A32;  /* Teks utama (bukan #000) */
  --accent-500:#3B82F6; /* Accent biru: data viz sekunder, info */
  --bg:       #F7F9FA;  /* Canvas app (bukan putih murni) */
  --surface:  #FFFFFF;  /* Kartu solid, area teks & angka */
  --hairline: #E3E8EC;  /* Border 1px */
  --muted:    #5B6B76;  /* Label sekunder/helper */
  /* Semantic — SELALU dipasangkan dengan ikon + label (colorblind-safe) */
  --success:#2E7D5B;  /* Tepat Waktu (✓) */
  --warning:#B7791F;  /* Pending (⚠) — amber tua, BUKAN kuning neon */
  --danger: #C0392B;  /* Telat/Tolak (⏰/✕) — merah-bata */
  --info:   #2563EB;  /* Tugas Luar (📍) */
  --radius:20px;
}
```
- Dark mode (opsional desktop): `--bg:#0F1518`, `--surface:#161F24`, teks `#E8EDF0`, primary `#16A6B3`.
- **Aturan a11y:** jangan pernah membedakan status HANYA dengan warna — wajib warna **+ ikon + teks** (triple cue). Badan teks & angka harus di `--surface` solid (target WCAG AA/AAA).

### 17.2 Typography — **Inter** (Google Font)
- Satu font untuk semua: **Inter**. Body **min 16px** di mobile.
- Angka penting (slip gaji, dashboard, jam, NIK) WAJIB pakai tabular + slashed zero:
  ```css
  .num{font-variant-numeric:tabular-nums;font-feature-settings:"tnum" 1,"zero" 1;}
  ```
- Skala: Display/jam 48–56px·700 · H1 24·700 · H2 18·600 · Body 16·400 · Label 13·500 · Nominal THP 32·700+tnum.

### 17.3 Functional Glassmorphism (Dos & Don'ts)
```css
.glass{ /* light: floating card & modal */
  background:rgba(255,255,255,.62);
  backdrop-filter:blur(16px) saturate(160%);
  -webkit-backdrop-filter:blur(16px) saturate(160%); /* wajib Safari iOS */
  border:1px solid rgba(255,255,255,.55);
  box-shadow:0 8px 32px rgba(14,124,134,.10),0 1px 2px rgba(30,42,50,.06);
  border-radius:20px;
}
.glass-dark{ /* HUD kamera di atas video gelap */
  background:rgba(18,26,30,.45);
  backdrop-filter:blur(20px) saturate(120%);
  border:1px solid rgba(255,255,255,.18);
  border-radius:24px;
}
```
- ✅ BOLEH: floating action card, modal konfirmasi, camera HUD overlay, bottom nav floating, toast.
- ❌ HARAM: badan teks panjang, **tabel & angka nominal**, form input, glass-di-atas-glass, background halaman penuh.
- **Performa HP low-end:** maksimal 2–3 elemen glass terlihat bersamaan (backdrop-filter berat di GPU).
- Aturan emas: **kaca = chrome (kontrol mengambang); konten (teks/angka/tabel) = solid surface.**

### 17.4 Mobile — Halaman Absensi & Face Scan (Pegawai)
- **Thumb zone:** jam digital raksasa + status geofencing di ATAS (zona lihat); tombol **"MULAI ABSEN"** full-width, tinggi ≥64px, radius 20px, teal primary, di SEPARUH BAWAH (zona tekan). Satu aksi dominan per layar. Target sentuh ≥48px.
- Status geofencing = kartu `.glass` (pin + check hijau + "Di Area Pabrik" + akurasi GPS).
- **Camera HUD face scan** (state machine — wajib jelas untuk pekerja non-tech):
  | State | Oval | Teks HUD | Feedback |
  |---|---|---|---|
  | Cari wajah | abu putus-putus | "Posisikan wajah di oval" | — |
  | Terdeteksi | kuning solid, pulse | "Tahan… memindai 🔍" | getar pendek |
  | Proses AI | teal + partikel berputar | "Memverifikasi identitas…" | — |
  | Berhasil | hijau + ✓ | "Wajah cocok ✓ — Tepat Waktu" | getar 200ms + ding |
  | Gagal | merah + ✕, shake | "Wajah tidak cocok, coba lagi" | getar ganda |
  - Oval (bukan kotak) + glow + partikel = sinyal universal "AI sedang memindai". Teks HUD ≥18px putih di `.glass-dark`.

### 17.5 Desktop — Dashboard Take-Home Pay (Keuangan)
- Layout: sidebar filter kiri · area utama tengah · panel detail/slip kanan. Grid 12 kolom.
- **Glanceable cards = persamaan rantai data:** 4 kartu sejajar dengan operator besar di antaranya → `GAJI POKOK + HONOR LEMBUR − POTONGAN = TAKE-HOME PAY`. Tiap kartu kecil cantumkan SUMBER ("dari kelas jabatan", "disetujui HRD") untuk buktikan rantai terikat.
- Kartu **THP = bintang**: border teal tebal, sedikit lebih besar, subtle glow. Angka 28–32px·700·tabular.
- Warna kartu: Pokok netral, Lembur accent biru, Potongan merah-bata, THP teal.
- **Penempatan tombol (anti-misclick):** "Export" & "Approve All" di top-right TAPI dipisah jarak ≥24px + warna beda. "Approve All" WAJIB modal konfirmasi `.glass` berisi ringkasan dampak (jumlah pegawai + total Rp). Aksi destruktif sembunyikan di menu `⋮`.
- Tabel: solid surface, sticky header, zebra halus, angka rata-kanan tabular-nums. JANGAN beri glass pada tabel.

### 17.6 Component Library (rekomendasi cepat)
- **Stack React:** shadcn/ui (kerangka + modal + form) + **Tremor** (dashboard & chart) + util `.glass` sendiri.
- **Stack Laravel + Livewire (proyek ini):** **DaisyUI + Preline** (Tailwind murni, tanpa React) + **Chart.js** untuk grafik. Theming DaisyUI di-set ke token teal di §17.1.
- Jangan tulis CSS glassmorphism/tabel dari nol — pakai util `.glass` (§17.3) + komponen library.

### 17.7 Tailwind config (drop-in)
```js
// tailwind.config.js — extend.colors
colors:{ brand:{50:'#E6F4F5',600:'#0E7C86',700:'#0A5E66'}, accent:'#3B82F6',
  ink:'#1E2A32', surface:'#FFFFFF', canvas:'#F7F9FA', hairline:'#E3E8EC', muted:'#5B6B76',
  success:'#2E7D5B', warning:'#B7791F', danger:'#C0392B', info:'#2563EB' }
// fontFamily.sans: ['Inter','system-ui','sans-serif']; borderRadius.DEFAULT:'20px'
```

---

## 18. Definition of Done (cek sebelum bilang "selesai")

- [ ] 3 role login & akses sesuai matriks RBAC.
- [ ] CRUD Kelas Jabatan & Pegawai jalan, gaji pokok mengikuti kelas.
- [ ] AI service (FastAPI buffalo_l) hidup di HF Space, `/embed` balikkan 512-d.
- [ ] Registrasi pegawai menyimpan embedding referensi.
- [ ] Absensi: GPS radius + cosine match (buffalo_l) + status benar + tersimpan DB.
- [ ] Pengajuan → verifikasi HRD → hanya `DISETUJUI` masuk gaji.
- [ ] THP terhitung otomatis & dapat ditelusuri ke sumber data.
- [ ] Dashboard HRD & Keuangan tampil data real (1.200 pegawai).
- [ ] Slip gaji PDF + anomaly flag tampil.
- [ ] Web app ter-deploy publik (Laravel Cloud) + AI service publik (HF Space).
- [ ] README lengkap dengan akun demo, asumsi, URL web & Space.
- [ ] UI patuh Design System §17: token warna teal, Inter+tabular-nums, glass hanya di floating/modal/HUD, kontras WCAG terjaga.
- [ ] Commit history logis sepanjang 24 jam.
