# PT Surya Komponen Nusantara HRIS (SKN Superapp)

Sistem Informasi Manajemen SDM (HRIS) MVP terintegrasi yang dirancang untuk PT Surya Komponen Nusantara guna mengelola data ±1.200 karyawan (produksi shift dan staf kantor). Aplikasi ini memiliki 3 peran utama (Pegawai, HRD, dan Keuangan) dengan integrasi geofencing GPS dan verifikasi wajah (Face Recognition AI) saat melakukan absensi.

Sistem ini dirancang dengan prinsip **rantai data terintegrasi**:
`Kelas Jabatan -> Gaji Pokok -> (+ Lembur disetujui, - Potongan keterlambatan/BPJS/Pajak) -> Take-Home Pay (THP) -> Dashboard & Slip Gaji PDF`

---

## 1. Teknologi yang Digunakan (Tech Stack)

Sistem dibangun dengan arsitektur 2-service (Web App Laravel + AI Service FastAPI):

*   **Full-stack Framework:** Laravel 12 + Livewire 3 (+ Volt) - Server-side rendering monolith
*   **Database:** PostgreSQL (Neon Serverless)
*   **Role & Permission:** Spatie Laravel Permission (Roles: `pegawai`, `hrd`, `keuangan`)
*   **AI Face Recognition Service (Stateless):** FastAPI + InsightFace `buffalo_l` (ONNX runtime) dideploy di Hugging Face Spaces (Docker SDK) untuk ekstraksi embedding 512-dimensi.
*   **File Storage:** Cloudflare R2 (S3-compatible) untuk foto referensi wajah & PDF lampiran.
*   **Ekspor Slip Gaji:** `barryvdh/laravel-dompdf` untuk pembuatan file PDF slip gaji resmi secara digital.
*   **Visualisasi Grafik:** Chart.js via CDN untuk dashboard statistik.
*   **Tools Lokal:** PHP Artisan Serve + Vite (`npm run dev`)

---

## 2. Cara Menjalankan Sistem Secara Lokal

### Persyaratan Sistem (Prerequisites)
*   PHP >= 8.2
*   Composer
*   Node.js & NPM
*   Database PostgreSQL (lokal atau Neon Cloud)

### Langkah Instalasi & Menjalankan
1.  **Clone Repository**
    ```bash
    git clone <repository-url> SKN-Superapp
    cd SKN-Superapp
    ```

2.  **Instal Dependensi PHP (Composer)**
    ```bash
    composer install
    ```

3.  **Instal Dependensi Frontend (NPM)**
    ```bash
    npm install
    ```

4.  **Konfigurasi Environment (`.env`)**
    Salin file `.env.example` menjadi `.env` dan sesuaikan isinya:
    ```bash
    cp .env.example .env
    ```
    *Konfigurasi utama yang perlu diisi meliputi koneksi PostgreSQL (`DB_*`), konfigurasi Cloudflare R2 (`AWS_*`), dan endpoint AI Service (`FACE_API_URL` & `FACE_API_KEY`).*

5.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

6.  **Jalankan Migrasi & Database Seeder**
    Jalankan perintah berikut untuk membuat struktur database beserta data demo lengkap:
    ```bash
    php artisan migrate:fresh --seed
    ```
    *Seeder akan membuat role, master departemen, master kelas jabatan, geofence lokasi kerja default (`HQ` & `FACTORY`), setting aplikasi, data karyawan demo, rekap absensi, pengajuan cuti/lembur, dan perhitungan payroll awal.*

7.  **Jalankan Server Lokal**
    Buka dua terminal berbeda untuk menjalankan server PHP dan kompilasi asset:
    *   **Terminal 1 (Laravel Server):**
        ```bash
        php artisan serve
        ```
        *(Aplikasi berjalan di [http://127.0.0.1:8000](http://127.0.0.1:8000))*
    *   **Terminal 2 (Asset Compiler):**
        ```bash
        npm run dev
        ```

---

## 3. Daftar Asumsi & Aturan Bisnis (Business Rules)

### A. Rantai A: Kelas Jabatan & Gaji Pokok
*   Gaji Pokok aktual pegawai wajib mengikuti rentang nominal (min s/d max) dari `JobClass` (Kelas Jabatan) masing-masing pegawai.
*   Perubahan Kelas Jabatan pegawai oleh HRD secara otomatis mengubah acuan rentang gaji pokok yang dapat diinput oleh Finance.

### B. Rantai B: Absensi, Geofencing, & Potongan Keterlambatan
*   **Geofencing & Koordinat:** Lokasi absensi valid harus berada di dalam radius lokasi kerja (`HQ`: 100m, `FACTORY`: 150m) atau radius `Assignment` (Tugas Luar) aktif.
*   **Waktu Kerja & Toleransi:** Jam masuk default adalah `08:00` WIB dengan toleransi keterlambatan 15 menit (diambil dari `AppSetting`). Absen setelah `08:15` WIB dihitung terlambat.
*   **Potongan Keterlambatan:** Dihitung dari akumulasi menit keterlambatan pada periode berjalan dikalikan **Rp1.000 per menit**.
*   **Status Absensi:**
    *   `present`: Hadir tepat waktu di radius kerja.
    *   `late`: Hadir terlambat (> 15 menit) di radius kerja.
    *   `field_duty`: Absen di luar radius kerja namun memiliki penugasan `field_duty` aktif dari HRD.
    *   `rejected_face`: Gagal absen karena similarity wajah di bawah threshold.
    *   `rejected_location`: Gagal absen karena koordinat berada di luar radius kerja tanpa penugasan.

### C. Rantai C: Pengajuan Lembur & Honor Lembur
*   **Gate Verifikasi HRD:** Hanya lembur yang berstatus `approved` oleh HRD yang dimasukkan ke perhitungan penggajian. Pengajuan berstatus `pending` atau `rejected` diabaikan.
*   **Perhitungan Gaji Lembur:**
    *   `upah_per_jam = (1 / 173) * Gaji Pokok`
    *   `honor_lembur = approved_overtime_hours * upah_per_jam * multiplier` (multiplier default `1.50` diatur oleh Keuangan).

### D. Verifikasi Wajah (Face Recognition AI)
*   Laravel bertindak sebagai controller yang mengirimkan gambar base64 ke AI service (`POST /embed`).
*   AI service di FastAPI mengekstrak wajah menggunakan model `InsightFace buffalo_l` dan mengembalikan vektor embedding 512-dimensi.
*   Perhitungan perbandingan (Cosine Similarity) dihitung di sisi Laravel untuk menjaga AI service tetap stateless & efisien.
*   Threshold kemiripan wajah diset default `0.45` (atau `0.70` tergantung konfigurasi `.env`).

### E. Formula Take Home Pay (THP)
```text
Take Home Pay = Gaji Pokok
              + Tunjangan Tetap
              + Honor Lembur (Approved)
              - Total Potongan
```
*Potongan meliputi:*
*   **BPJS Kesehatan:** 1% dari Gaji Pokok
*   **BPJS Ketenagakerjaan:** 2% dari Gaji Pokok
*   **PPh 21:** Rp50.000 (hanya untuk Gaji Pokok >= Rp8.000.000)
*   **Potongan Keterlambatan:** Rp1.000 / menit terlambat
*   **Potongan Lainnya / Pinjaman:** Diinput manual oleh Finance

---

## 4. Akun Demo untuk Setiap Peran

Setelah menjalankan database seeder, Anda dapat menggunakan akun-akun demo berikut:

| Peran (Role) | Email | Password | Kegunaan Utama |
|---|---|---|---|
| **Pegawai** | `pegawai@demo.com` | `password` | Melakukan absensi (GPS + Wajah), mengajukan cuti/izin/sakit, mengajukan lembur, melihat rekap gaji & slip gaji sendiri. |
| **HRD** | `hrd@demo.com` | `password` | Mengelola data pegawai & kelas jabatan, memverifikasi (setuju/tolak) pengajuan cuti/lembur, melakukan koreksi absensi pegawai, mempublikasikan pengumuman & penugasan. |
| **Keuangan / Finance** | `keuangan@demo.com` | `password` | Mengatur gaji pokok aktual pegawai, mengelola potongan tetap & tarif lembur, men-generate & mem-finalisasi payroll bulanan, mengunduh slip PDF & ekspor CSV. |

---

## 5. URL Deploy Publik

*   **Web Portal (Laravel Cloud / Railway):** `https://tigapriahebat.web.id/`
*   **AI Service (Hugging Face Spaces):** [https://sahrulramadhani29-hris-face-recognition-ai.hf.space](https://sahrulramadhani29-hris-face-recognition-ai.hf.space)
*   **AI Service Health Status:** [https://sahrulramadhani29-hris-face-recognition-ai.hf.space/health](https://sahrulramadhani29-hris-face-recognition-ai.hf.space/health)
