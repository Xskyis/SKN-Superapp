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
| `pegawai` | Absensi, Pengajuan (izin/cuti/sakit/lembur) | Komponen gaji sendiri, status pengajuan, penugasan, pengumuman | hanya data dirinya |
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
TAHAP 2  Pegawai ajukan Izin / Cuti / Sakit (lampiran) / Lembur (jam) → status PENDING
TAHAP 3  HRD verifikasi → DISETUJUI / DITOLAK   (GATE wajib)
TAHAP 4  Keuangan: THP = Gaji Pokok + Honor Lembur(disetujui) − Potongan
TAHAP 5  Dashboard HRD (rekap hadir/izin/cuti/tugas luar) + Dashboard Keuangan
         (total gaji pokok + total honor lembur + komposisi beban) — real-time
```

**GATE KRITIS (Tahap 3):** Lembur yang BELUM disetujui HRD **TIDAK BOLEH** masuk hitungan Keuangan. Ini syarat eksplisit. Jangan pernah hitung honor lembur dari pengajuan berstatus `PENDING`/`DITOLAK`.

**TUGAS LUAR:** status `TUGAS_LUAR` harus punya sumber yang jelas: berasal dari penugasan aktif yang dibuat HRD, atau dari koreksi/verifikasi HRD atas absensi di luar radius. Jangan otomatis menganggap semua lokasi di luar radius sebagai tugas luar; jika tidak ada penugasan/verifikasi, tandai sebagai anomali untuk ditinjau HRD.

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
- `attendances` — `employee_id`, `date`, `check_in`, `check_out`, `lat`, `lng`, `status` (TEPAT_WAKTU/TERLAMBAT/IZIN/CUTI/SAKIT/TUGAS_LUAR), **`face_similarity` (cosine score)**, `assignment_id` nullable, `is_anomaly`.
- `leave_requests` — pengajuan izin/cuti/sakit: `type` (IZIN/CUTI/SAKIT), `start_date`, `end_date`, `reason`, `attachment_url`, `status` (PENDING/DISETUJUI/DITOLAK), `verified_by`, `verified_at`.
- `overtimes` — `employee_id`, `date`, `start_time`, `end_time`, `hours`, `status`, `verified_by`, `verified_at`.
- `salary_components` — per pegawai/periode: gaji pokok, tunjangan, potongan-potongan (BPJS, PPh21, telat, pinjaman).
- `payrolls` — hasil kalkulasi per pegawai per periode: `base_salary`, `overtime_pay`, `deductions`, `take_home_pay`, `status` (DRAFT/FINAL).
- `assignments` (penugasan, termasuk tugas luar) & `announcements` (pengumuman).
- `audit_logs` (opsional bonus) — actor, action, entity, before/after, timestamp.

> `face_embedding` boleh disimpan sebagai kolom JSON (array 512 float). Jika ingin lebih rapi, aktifkan ekstensi `pgvector` di Neon dan pakai tipe `vector(512)` + operator cosine bawaan — opsional, jangan jadi blocker.

---

## 10. State Machine (status — jangan dilanggar)

- **Absensi:** `Belum Absen → (GPS+wajah OK) → TEPAT_WAKTU | TERLAMBAT | TUGAS_LUAR`; gagal → ulang. `TUGAS_LUAR` butuh assignment aktif atau koreksi HRD.
- **Pengajuan izin/cuti/sakit/lembur:** `PENDING → DISETUJUI | DITOLAK`. Hanya `DISETUJUI` berdampak ke dashboard/gaji.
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

Sesuai soal, bonus/pembeda yang boleh dikerjakan setelah MVP:
1. **Anomaly detection absensi** (rule-based) — flag absen di luar radius / jam tak wajar / lompatan lokasi → badge merah di Dashboard HRD; set `attendances.is_anomaly`.
2. **Notifikasi status** — pemberitahuan sederhana untuk pengajuan disetujui/ditolak dan payroll final.
3. **Ekspor slip gaji/rekap PDF/Excel** — PDF slip gaji via DomPDF; Excel/CSV untuk rekap absensi atau payroll jika waktu cukup.
4. **Grafik trend** — tren hadir/izin/cuti/tugas luar dan komposisi beban gaji.
5. **Audit log** — actor, action, entity, before/after, timestamp untuk perubahan penting.

Prioritas demo: anomaly detection + slip PDF lebih dulu, lalu grafik trend/notifikasi/audit log jika waktu cukup.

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
8. Pengajuan izin/cuti/sakit/lembur + verifikasi HRD (gate Tahap 3).
9. Engine penggajian → THP (Rantai B+C lengkap).
10. Dashboard HRD + Keuangan + Chart.js.
11. Seed 1.200 pegawai (setelah penggajian benar; embedding placeholder).
12. Bonus: anomaly detection, notifikasi status, ekspor PDF/Excel, grafik trend, audit log.
13. README + polish + code freeze + rehearsal demo.

---

## 17. Definition of Done (cek sebelum bilang "selesai")

### MVP Wajib

- [ ] 3 role login & akses sesuai matriks RBAC.
- [ ] CRUD Kelas Jabatan & Pegawai jalan, gaji pokok mengikuti kelas.
- [ ] AI service (FastAPI buffalo_l) hidup di HF Space, `/embed` balikkan 512-d.
- [ ] Registrasi pegawai menyimpan embedding referensi.
- [ ] Absensi: GPS radius + cosine match (buffalo_l) + status benar + tersimpan DB.
- [ ] Pengajuan izin/cuti/sakit/lembur → verifikasi HRD → hanya `DISETUJUI` masuk dashboard/gaji.
- [ ] THP terhitung otomatis & dapat ditelusuri ke sumber data.
- [ ] Dashboard HRD & Keuangan tampil data real (1.200 pegawai).
- [ ] Web app ter-deploy publik (Laravel Cloud) + AI service publik (HF Space).
- [ ] README lengkap dengan akun demo, asumsi, URL web & Space.
- [ ] Commit history logis sepanjang 24 jam.

### Bonus Pembeda

- [ ] Anomaly detection absensi tampil.
- [ ] Notifikasi status tampil.
- [ ] Ekspor slip gaji/rekap PDF atau Excel tersedia.
- [ ] Grafik trend tampil.
- [ ] Audit log perubahan penting tersedia.
