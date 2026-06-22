# Database Schema HRIS SKN Superapp

Dokumen ini menjelaskan struktur database project HRIS Laravel + PostgreSQL Neon untuk kebutuhan frontend dan integrasi fitur. Semua file upload disimpan di Cloudflare R2, sedangkan database hanya menyimpan path atau URL file.

## Ringkasan Modul

- Auth dan RBAC: `users`, `roles`, `permissions`, tabel pivot Spatie Permission.
- Master HRD: `departments`, `work_locations`, `job_classes`, `employees`.
- Absensi dan AI: `attendances`, `assignments`, data wajah di `employees`.
- Pengajuan pegawai: `leave_requests`, `overtime_requests`.
- Verifikasi/status history: `leave_request_status_histories`, `overtime_request_status_histories`, `payroll_status_histories`.
- Payroll: `salary_components`, `overtime_rates`, `deduction_types`, `employee_deductions`, `payroll_periods`, `payrolls`, `payroll_overtimes`, `payroll_deductions`.
- Dashboard dan audit: data dashboard diambil dari tabel transaksi, ditambah `audit_logs`.
- Komunikasi internal: `announcements`, `notifications`.
- Konfigurasi dinamis: `app_settings`.

## Konvensi Umum

- Primary key mayoritas tabel: `id`.
- Timestamp standar Laravel: `created_at`, `updated_at`.
- Nilai uang memakai `unsignedBigInteger`, disimpan sebagai nominal integer Rupiah.
- Path file R2 disimpan sebagai string, contoh: `employees/reference-faces/SKN0001.jpg`.
- Status disimpan sebagai string/enum agar frontend mudah mapping ke badge.
- Data penting tidak hardcode di frontend. Ambil dari API yang membaca tabel-tabel ini.

## Tabel Auth Laravel

### `users`

Menyimpan akun login aplikasi.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `name` | string | no | Nama user login |
| `email` | string unique | no | Email login |
| `email_verified_at` | timestamp | yes | Waktu verifikasi email |
| `password` | string | no | Password hash |
| `is_active` | boolean | no | Status akun aktif |
| `remember_token` | string | yes | Token remember me |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Relasi frontend penting:
- `users.id` terhubung ke `employees.user_id`.
- Role user dibaca melalui tabel Spatie `model_has_roles`.

### `password_reset_tokens`

Menyimpan token reset password.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `email` | string primary | no | Email pemilik token |
| `token` | string | no | Token reset |
| `created_at` | timestamp | yes | Waktu token dibuat |

### `sessions`

Menyimpan session login jika session driver memakai database.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | string primary | no | Session id |
| `user_id` | bigint index | yes | User terkait |
| `ip_address` | string(45) | yes | IP pengguna |
| `user_agent` | text | yes | Browser/device pengguna |
| `payload` | longText | no | Payload session |
| `last_activity` | integer index | no | Timestamp aktivitas terakhir |

## Tabel RBAC Spatie Permission

### `roles`

Role wajib MVP: `pegawai`, `hrd`, `keuangan`.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `name` | string | no | Nama role |
| `guard_name` | string | no | Guard Laravel, biasanya `web` |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `permissions`

Permission aksi aplikasi.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `name` | string | no | Nama permission |
| `guard_name` | string | no | Guard Laravel |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Permission demo yang tersedia:
- `manage employees`
- `manage job classes`
- `manage attendances`
- `approve requests`
- `manage payroll`
- `view hrd dashboard`
- `view finance dashboard`
- `submit attendance`
- `submit leave request`
- `view own salary`

### `model_has_roles`

Pivot user ke role.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `role_id` | bigint FK | no | FK ke `roles.id` |
| `model_type` | string | no | Class model, biasanya `App\Models\User` |
| `model_id` | bigint | no | ID user/model |

### `model_has_permissions`

Pivot user ke permission langsung.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `permission_id` | bigint FK | no | FK ke `permissions.id` |
| `model_type` | string | no | Class model |
| `model_id` | bigint | no | ID user/model |

### `role_has_permissions`

Pivot role ke permission.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `permission_id` | bigint FK | no | FK ke `permissions.id` |
| `role_id` | bigint FK | no | FK ke `roles.id` |

## Master HRD

### `departments`

Master departemen.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `code` | string(32) unique | no | Kode departemen, contoh `HRD`, `FIN`, `PRD` |
| `name` | string | no | Nama departemen |
| `description` | text | yes | Deskripsi |
| `is_active` | boolean | no | Status aktif |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Dipakai di:
- `employees.department_id`
- `assignments.department_id`

### `work_locations`

Master lokasi kerja dan geofencing.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `code` | string(32) unique | no | Kode lokasi, contoh `HQ`, `FACTORY` |
| `name` | string | no | Nama lokasi |
| `address` | text | yes | Alamat lokasi |
| `latitude` | decimal(10,7) | no | Latitude titik pusat |
| `longitude` | decimal(10,7) | no | Longitude titik pusat |
| `radius_meters` | unsigned integer | no | Radius valid absen dalam meter |
| `is_active` | boolean | no | Status aktif |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Dipakai di:
- `employees.work_location_id`
- `attendances.work_location_id`

### `job_classes`

Master kelas jabatan dan range gaji.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `code` | string(32) unique | no | Kode kelas jabatan |
| `name` | string | no | Nama kelas jabatan |
| `min_salary` | unsigned bigint | no | Gaji minimum |
| `max_salary` | unsigned bigint | no | Gaji maksimum |
| `default_allowance` | unsigned bigint | no | Tunjangan default |
| `description` | text | yes | Deskripsi |
| `is_active` | boolean | no | Status aktif |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Dipakai di:
- `employees.job_class_id`
- `overtime_rates.job_class_id`

### `employees`

Master pegawai. Ini pusat data karyawan.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `user_id` | bigint FK unique | yes | Akun login pegawai, FK ke `users.id` |
| `department_id` | bigint FK | no | FK ke `departments.id` |
| `job_class_id` | bigint FK | no | FK ke `job_classes.id` |
| `work_location_id` | bigint FK | no | FK ke `work_locations.id` |
| `nik` | string(32) unique | no | Nomor induk karyawan |
| `name` | string | no | Nama pegawai |
| `email` | string unique | yes | Email pegawai |
| `phone` | string(32) | yes | Nomor telepon |
| `employment_type` | enum | no | `production_shift`, `office` |
| `status` | enum | no | `active`, `inactive`, `suspended` |
| `reference_face_photo_path` | string | yes | Path foto referensi wajah di R2 |
| `face_embedding` | json | yes | Embedding wajah referensi dari AI |
| `face_registered_at` | timestamp | yes | Waktu wajah didaftarkan |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |
| `deleted_at` | timestamp | yes | Soft delete |

Catatan frontend:
- Gunakan `reference_face_photo_path` sebagai foto wajah referensi pegawai.
- `face_embedding` tidak perlu ditampilkan mentah kecuali halaman debug/admin.
- Badge status pegawai berdasarkan `status`.

## Konfigurasi Sistem

### `app_settings`

Menyimpan setting yang tidak boleh hardcode.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `group` | string(64) | no | Grup setting, contoh `attendance`, `ai`, `payroll` |
| `key` | string(128) | no | Nama setting |
| `value` | text | yes | Nilai setting |
| `type` | string(32) | no | Tipe nilai, contoh `string`, `integer`, `decimal`, `time` |
| `description` | text | yes | Deskripsi |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Setting demo penting:
- `attendance.attendance_start_time`
- `attendance.attendance_end_time`
- `attendance.late_tolerance_minutes`
- `attendance.default_geofence_radius_meter`
- `ai.face_similarity_threshold`
- `payroll.overtime_formula`
- `system.currency`

## Absensi dan AI

### `attendances`

Menyimpan absensi harian pegawai, validasi lokasi, validasi wajah, dan koreksi HRD.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `employee_id` | bigint FK | no | FK ke `employees.id` |
| `work_location_id` | bigint FK | yes | Lokasi kerja terkait |
| `assignment_id` | bigint FK | yes | FK ke `assignments.id` untuk tugas luar |
| `attendance_date` | date | no | Tanggal absensi |
| `check_in_at` | timestamp | yes | Jam masuk |
| `check_out_at` | timestamp | yes | Jam pulang |
| `check_in_latitude` | decimal(10,7) | yes | Latitude saat masuk |
| `check_in_longitude` | decimal(10,7) | yes | Longitude saat masuk |
| `check_out_latitude` | decimal(10,7) | yes | Latitude saat pulang |
| `check_out_longitude` | decimal(10,7) | yes | Longitude saat pulang |
| `distance_meters` | unsigned integer | yes | Jarak dari titik lokasi kerja |
| `face_similarity` | decimal(5,2) | yes | Skor kemiripan wajah |
| `status` | string(32) | no | Status absensi |
| `late_minutes` | unsigned integer | no | Menit terlambat |
| `is_location_valid` | boolean | no | Valid/tidak lokasi |
| `is_face_verified` | boolean | no | Valid/tidak wajah |
| `is_anomaly` | boolean | no | Penanda anomali |
| `anomaly_reason` | text | yes | Alasan anomali |
| `corrected_by` | bigint FK | yes | User HRD yang koreksi |
| `corrected_at` | timestamp | yes | Waktu koreksi |
| `correction_note` | text | yes | Catatan koreksi |
| `note` | text | yes | Catatan umum absensi |
| `face_error_message` | text | yes | Pesan error verifikasi wajah |
| `location_error_message` | text | yes | Pesan error geofence |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Status absensi yang dipakai demo:
- `present`: hadir normal.
- `late`: terlambat.
- `permission`: izin.
- `leave`: cuti.
- `sick`: sakit.
- `field_duty`: tugas luar.
- `absent`: tidak hadir.
- `rejected_face`: ditolak karena wajah tidak cocok.
- `rejected_location`: ditolak karena lokasi tidak valid.
- `outside_radius`: lokasi di luar radius.

Rule frontend:
- Tampilkan tombol absen masuk jika belum ada `check_in_at`.
- Tampilkan tombol absen pulang jika sudah `check_in_at` dan belum `check_out_at`.
- Status gagal wajah: `is_face_verified = false` atau `status = rejected_face`.
- Status gagal lokasi: `is_location_valid = false` atau `status in rejected_location/outside_radius`.
- Dashboard HRD menghitung dari `attendance_date` dan `status`.

### `assignments`

Penugasan dari HRD, termasuk tugas luar.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `employee_id` | bigint FK | yes | Pegawai target, nullable jika untuk departemen |
| `department_id` | bigint FK | yes | Departemen target |
| `created_by` | bigint FK | no | User HRD pembuat |
| `title` | string | no | Judul tugas |
| `description` | text | yes | Deskripsi |
| `type` | enum | no | `general`, `field_duty` |
| `start_date` | date | no | Tanggal mulai |
| `end_date` | date | yes | Tanggal selesai |
| `latitude` | decimal(10,7) | yes | Lokasi tugas luar |
| `longitude` | decimal(10,7) | yes | Lokasi tugas luar |
| `radius_meters` | unsigned integer | yes | Radius tugas luar |
| `status` | enum | no | `draft`, `published`, `completed`, `cancelled` |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Dipakai di:
- `attendances.assignment_id` untuk status `field_duty`.

## Pengajuan Pegawai

### `leave_requests`

Pengajuan izin, cuti, dan sakit.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `employee_id` | bigint FK | no | Pegawai pengaju |
| `type` | enum | no | `permission`, `leave`, `sick` |
| `start_date` | date | no | Tanggal mulai |
| `end_date` | date | no | Tanggal selesai |
| `reason` | text | no | Alasan pengajuan |
| `attachment_path` | string | yes | Path lampiran R2, wajib secara UI untuk sakit |
| `status` | enum | no | `pending`, `approved`, `rejected` |
| `verified_by` | bigint FK | yes | User HRD yang verifikasi |
| `verified_at` | timestamp | yes | Waktu verifikasi |
| `verification_note` | text | yes | Catatan HRD |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Rule frontend:
- Pegawai bisa membuat dan melihat riwayat miliknya.
- HRD bisa approve/reject saat `status = pending`.
- Untuk `type = sick`, tampilkan upload lampiran.

### `leave_request_status_histories`

Riwayat perubahan status cuti/izin/sakit.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `leave_request_id` | bigint FK | no | FK ke `leave_requests.id` |
| `old_status` | string(32) | yes | Status sebelumnya |
| `new_status` | string(32) | no | Status baru |
| `changed_by` | bigint FK | yes | User yang mengubah |
| `note` | text | yes | Catatan perubahan |
| `created_at` | timestamp | yes | Waktu perubahan |

### `overtime_requests`

Pengajuan lembur pegawai.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `employee_id` | bigint FK | no | Pegawai pengaju |
| `overtime_date` | date | no | Tanggal lembur |
| `start_time` | time | no | Jam mulai |
| `end_time` | time | no | Jam selesai |
| `hours` | decimal(5,2) | no | Total jam lembur |
| `reason` | text | yes | Alasan lembur |
| `status` | enum | no | `pending`, `approved`, `rejected` |
| `verified_by` | bigint FK | yes | User HRD yang verifikasi |
| `verified_at` | timestamp | yes | Waktu verifikasi |
| `verification_note` | text | yes | Catatan HRD |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Rule frontend:
- Payroll hanya boleh menghitung `overtime_requests.status = approved`.
- HRD approve/reject dari halaman verifikasi lembur.

### `overtime_request_status_histories`

Riwayat perubahan status lembur.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `overtime_request_id` | bigint FK | no | FK ke `overtime_requests.id` |
| `old_status` | string(32) | yes | Status sebelumnya |
| `new_status` | string(32) | no | Status baru |
| `changed_by` | bigint FK | yes | User yang mengubah |
| `note` | text | yes | Catatan perubahan |
| `created_at` | timestamp | yes | Waktu perubahan |

## Pengumuman dan Notifikasi

### `announcements`

Pengumuman dari HRD.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `created_by` | bigint FK | no | User pembuat |
| `title` | string | no | Judul |
| `content` | text | no | Isi pengumuman |
| `audience` | enum | no | `all`, `employee`, `hrd`, `finance` |
| `published_at` | timestamp | yes | Waktu publish |
| `expires_at` | timestamp | yes | Waktu kadaluarsa |
| `is_active` | boolean | no | Status aktif |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `notifications`

Notifikasi per user.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `user_id` | bigint FK | no | Penerima notifikasi |
| `title` | string | no | Judul notifikasi |
| `message` | text | no | Isi notifikasi |
| `type` | string(64) | yes | Jenis notifikasi |
| `read_at` | timestamp | yes | Waktu dibaca |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

## Payroll dan Keuangan

### `salary_components`

Komponen gaji per pegawai per periode. Cocok untuk form CRUD gaji/potongan dasar.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `employee_id` | bigint FK | no | Pegawai |
| `period` | string(7) | no | Periode `YYYY-MM` |
| `base_salary` | unsigned bigint | no | Gaji pokok |
| `fixed_allowance` | unsigned bigint | no | Tunjangan tetap |
| `bpjs_health_deduction` | unsigned bigint | no | Potongan BPJS Kesehatan |
| `bpjs_employment_deduction` | unsigned bigint | no | Potongan BPJS Ketenagakerjaan |
| `pph21_deduction` | unsigned bigint | no | Potongan PPh 21 |
| `late_deduction` | unsigned bigint | no | Potongan keterlambatan |
| `loan_deduction` | unsigned bigint | no | Potongan pinjaman |
| `other_deduction` | unsigned bigint | no | Potongan lain |
| `notes` | text | yes | Catatan |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `overtime_rates`

Konfigurasi tarif lembur.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `job_class_id` | bigint FK | yes | Tarif khusus kelas jabatan, null untuk default |
| `name` | string | no | Nama tarif |
| `calculation_type` | enum | no | `monthly_salary_divisor`, `fixed_hourly_rate` |
| `salary_divisor` | unsigned integer | no | Pembagi gaji, default 173 |
| `multiplier` | decimal(5,2) | no | Pengali lembur |
| `fixed_hourly_rate` | unsigned bigint | yes | Tarif tetap per jam |
| `effective_from` | date | no | Mulai berlaku |
| `effective_until` | date | yes | Selesai berlaku |
| `is_active` | boolean | no | Status aktif |
| `created_by` | bigint FK | yes | User keuangan pembuat |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `deduction_types`

Master jenis potongan.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `code` | string(64) unique | no | Kode potongan |
| `name` | string | no | Nama potongan |
| `category` | enum | no | `bpjs_health`, `bpjs_employment`, `pph21`, `late`, `loan`, `other` |
| `calculation_type` | enum | no | `fixed`, `percentage`, `manual` |
| `percentage` | decimal(5,2) | yes | Persentase potongan |
| `fixed_amount` | unsigned bigint | yes | Nominal tetap |
| `is_active` | boolean | no | Status aktif |
| `created_by` | bigint FK | yes | User keuangan pembuat |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `employee_deductions`

Potongan khusus pegawai per periode.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `employee_id` | bigint FK | no | Pegawai |
| `deduction_type_id` | bigint FK | no | Jenis potongan |
| `period` | string(7) | no | Periode `YYYY-MM` |
| `amount` | unsigned bigint | no | Nominal potongan |
| `notes` | text | yes | Catatan |
| `created_by` | bigint FK | yes | User pembuat |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `payroll_periods`

Periode payroll bulanan.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `name` | string | no | Nama periode |
| `month` | unsigned tiny integer | no | Bulan |
| `year` | unsigned small integer | no | Tahun |
| `start_date` | date | no | Awal periode |
| `end_date` | date | no | Akhir periode |
| `status` | string(32) | no | `draft`, `processed`, `finalized`, `paid` |
| `created_by` | bigint FK | yes | User keuangan pembuat |
| `processed_at` | timestamp | yes | Waktu proses |
| `finalized_at` | timestamp | yes | Waktu final |
| `paid_at` | timestamp | yes | Waktu bayar |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `payrolls`

Hasil perhitungan gaji pegawai.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `employee_id` | bigint FK | no | Pegawai |
| `payroll_period_id` | bigint FK | yes | FK ke `payroll_periods.id` |
| `period` | string(7) | no | Periode `YYYY-MM` |
| `base_salary` | unsigned bigint | no | Gaji pokok |
| `fixed_allowance` | unsigned bigint | no | Tunjangan tetap |
| `approved_overtime_hours` | decimal(8,2) | no | Total jam lembur approved |
| `overtime_pay` | unsigned bigint | no | Total honor lembur |
| `gross_salary` | unsigned bigint | no | Gaji kotor sebelum potongan |
| `total_deductions` | unsigned bigint | no | Total potongan |
| `take_home_pay` | unsigned bigint | no | Gaji bersih |
| `calculation_snapshot` | json | yes | Snapshot rumus dan sumber perhitungan |
| `status` | enum/string | no | `draft`, `final` atau status payroll terkait |
| `generated_at` | timestamp | yes | Waktu payroll digenerate |
| `finalized_by` | bigint FK | yes | User keuangan finalisasi |
| `finalized_at` | timestamp | yes | Waktu finalisasi |
| `slip_path` | string | yes | Path slip gaji PDF di R2 |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

Rumus MVP:

```text
take_home_pay = base_salary + fixed_allowance + overtime_pay - total_deductions
gross_salary = base_salary + fixed_allowance + overtime_pay
```

Rule penting:
- `overtime_pay` hanya boleh bersumber dari lembur yang `approved`.
- Slip gaji hanya menyimpan path di `slip_path`.

### `payroll_overtimes`

Detail lembur yang masuk ke payroll.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `payroll_id` | bigint FK | no | FK ke `payrolls.id` |
| `overtime_request_id` | bigint FK | no | FK ke `overtime_requests.id` |
| `overtime_date` | date | no | Tanggal lembur |
| `total_hours` | decimal(8,2) | no | Total jam |
| `rate_per_hour` | unsigned bigint | no | Tarif per jam |
| `amount` | unsigned bigint | no | Nominal lembur |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `payroll_deductions`

Detail potongan yang masuk ke payroll.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `payroll_id` | bigint FK | no | FK ke `payrolls.id` |
| `deduction_type_id` | bigint FK | yes | FK ke `deduction_types.id` |
| `type` | string(64) | no | Kode tipe potongan |
| `name` | string | no | Nama potongan |
| `amount` | unsigned bigint | no | Nominal potongan |
| `description` | text | yes | Deskripsi |
| `source_type` | string | yes | Sumber potongan, contoh class Attendance/manual |
| `source_id` | bigint | yes | ID sumber jika ada |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

### `payroll_status_histories`

Riwayat perubahan status payroll.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `payroll_id` | bigint FK | no | FK ke `payrolls.id` |
| `old_status` | string(32) | yes | Status sebelumnya |
| `new_status` | string(32) | no | Status baru |
| `changed_by` | bigint FK | yes | User yang mengubah |
| `note` | text | yes | Catatan perubahan |
| `created_at` | timestamp | yes | Waktu perubahan |

## Audit

### `audit_logs`

Riwayat aksi penting.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `actor_id` | bigint FK | yes | User pelaku |
| `action` | string | no | Nama aksi, contoh `payroll.generated` |
| `entity_type` | string | no | Nama class/entity |
| `entity_id` | unsigned bigint | yes | ID entity |
| `before` | json | yes | Data sebelum perubahan |
| `after` | json | yes | Data setelah perubahan |
| `ip_address` | string(45) | yes | IP pengguna |
| `user_agent` | text | yes | Browser/device |
| `created_at` | timestamp | yes | Waktu dibuat |
| `updated_at` | timestamp | yes | Waktu diubah |

## Tabel Sistem Laravel

### `cache`

Tabel cache Laravel.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `key` | string primary | no | Key cache |
| `value` | mediumText | no | Value cache |
| `expiration` | integer | no | Waktu expire |

### `cache_locks`

Lock cache Laravel.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `key` | string primary | no | Key lock |
| `owner` | string | no | Pemilik lock |
| `expiration` | integer | no | Waktu expire |

### `jobs`

Queue jobs Laravel.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `queue` | string index | no | Nama queue |
| `payload` | longText | no | Payload job |
| `attempts` | unsigned tiny integer | no | Jumlah percobaan |
| `reserved_at` | unsigned integer | yes | Waktu reserved |
| `available_at` | unsigned integer | no | Waktu tersedia |
| `created_at` | unsigned integer | no | Waktu dibuat |

### `job_batches`

Batch queue Laravel.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | string primary | no | ID batch |
| `name` | string | no | Nama batch |
| `total_jobs` | integer | no | Total job |
| `pending_jobs` | integer | no | Job pending |
| `failed_jobs` | integer | no | Job gagal |
| `failed_job_ids` | longText | no | ID job gagal |
| `options` | mediumText | yes | Opsi batch |
| `cancelled_at` | integer | yes | Waktu cancel |
| `created_at` | integer | no | Waktu dibuat |
| `finished_at` | integer | yes | Waktu selesai |

### `failed_jobs`

Queue jobs yang gagal.

| Kolom | Tipe | Nullable | Keterangan |
|---|---:|:---:|---|
| `id` | bigint | no | Primary key |
| `uuid` | string unique | no | UUID job |
| `connection` | text | no | Koneksi queue |
| `queue` | text | no | Nama queue |
| `payload` | longText | no | Payload job |
| `exception` | longText | no | Exception |
| `failed_at` | timestamp | no | Waktu gagal |

## Relasi Penting Untuk Frontend

### Profil Pegawai

```text
users.id
  -> employees.user_id

employees.department_id
  -> departments.id

employees.job_class_id
  -> job_classes.id

employees.work_location_id
  -> work_locations.id
```

### Absensi

```text
employees.id
  -> attendances.employee_id

work_locations.id
  -> attendances.work_location_id

assignments.id
  -> attendances.assignment_id

users.id
  -> attendances.corrected_by
```

### Pengajuan

```text
employees.id
  -> leave_requests.employee_id
  -> overtime_requests.employee_id

users.id
  -> leave_requests.verified_by
  -> overtime_requests.verified_by
```

### Payroll

```text
employees.id
  -> payrolls.employee_id

payroll_periods.id
  -> payrolls.payroll_period_id

payrolls.id
  -> payroll_overtimes.payroll_id
  -> payroll_deductions.payroll_id

overtime_requests.id
  -> payroll_overtimes.overtime_request_id

deduction_types.id
  -> payroll_deductions.deduction_type_id
  -> employee_deductions.deduction_type_id
```

## Kebutuhan Halaman Frontend

### Login

Data utama:
- `users`
- `roles`
- `model_has_roles`

Output minimal API:
- user id
- name
- email
- role
- employee profile jika role `pegawai`

### Dashboard HRD

Ambil agregasi dari:
- `employees`
- `attendances`
- `leave_requests`
- `overtime_requests`
- `assignments`

Filter:
- tanggal
- periode
- departemen
- lokasi kerja

Card yang bisa dibuat:
- total pegawai aktif
- hadir hari ini
- terlambat
- izin/cuti/sakit
- tugas luar
- rejected face
- rejected location

### Dashboard Keuangan

Ambil agregasi dari:
- `payroll_periods`
- `payrolls`
- `payroll_overtimes`
- `payroll_deductions`
- `deduction_types`

Card yang bisa dibuat:
- total gaji pokok
- total honor lembur
- total potongan
- total take-home pay
- jumlah payroll draft/final

### Halaman Pegawai

Ambil dari:
- `employees`
- `departments`
- `job_classes`
- `work_locations`
- `users`

Field form penting:
- NIK
- nama
- email
- telepon
- departemen
- kelas jabatan
- lokasi kerja
- tipe kerja
- status
- foto referensi wajah

### Halaman Absensi Pegawai

Ambil dari:
- `attendances`
- `employees`
- `work_locations`
- `assignments`

Field submit absen:
- latitude
- longitude
- foto live untuk AI service
- tipe aksi: check-in atau check-out

Response yang baik untuk frontend:
- status absensi
- face similarity
- is face verified
- is location valid
- error message wajah/lokasi jika ditolak

### Halaman Pengajuan Pegawai

Ambil dari:
- `leave_requests`
- `overtime_requests`

Form:
- cuti/izin/sakit: type, start date, end date, reason, attachment jika sakit.
- lembur: overtime date, start time, end time, reason.

### Halaman Verifikasi HRD

Ambil dari:
- `leave_requests`
- `overtime_requests`
- `leave_request_status_histories`
- `overtime_request_status_histories`

Aksi:
- approve
- reject
- isi verification note

### Halaman Payroll Keuangan

Ambil dari:
- `payroll_periods`
- `salary_components`
- `overtime_rates`
- `deduction_types`
- `employee_deductions`
- `payrolls`
- `payroll_overtimes`
- `payroll_deductions`

Aksi:
- CRUD gaji pokok/tunjangan.
- CRUD tarif lembur.
- CRUD potongan.
- Generate payroll.
- Finalisasi payroll.
- Lihat slip gaji.

## Status dan Badge UI

### Role

| Value | Label UI |
|---|---|
| `pegawai` | Pegawai |
| `hrd` | HRD |
| `keuangan` | Keuangan |

### Employee Status

| Value | Label UI |
|---|---|
| `active` | Aktif |
| `inactive` | Nonaktif |
| `suspended` | Suspended |

### Attendance Status

| Value | Label UI |
|---|---|
| `present` | Hadir |
| `late` | Terlambat |
| `permission` | Izin |
| `leave` | Cuti |
| `sick` | Sakit |
| `field_duty` | Tugas Luar |
| `absent` | Alpa |
| `rejected_face` | Ditolak Wajah |
| `rejected_location` | Ditolak Lokasi |
| `outside_radius` | Di Luar Radius |

### Request Status

| Value | Label UI |
|---|---|
| `pending` | Menunggu |
| `approved` | Disetujui |
| `rejected` | Ditolak |

### Assignment Status

| Value | Label UI |
|---|---|
| `draft` | Draft |
| `published` | Dipublikasikan |
| `completed` | Selesai |
| `cancelled` | Dibatalkan |

### Payroll Period Status

| Value | Label UI |
|---|---|
| `draft` | Draft |
| `processed` | Diproses |
| `finalized` | Final |
| `paid` | Dibayar |

### Payroll Status

| Value | Label UI |
|---|---|
| `draft` | Draft |
| `final` | Final |

## Catatan AI dan R2 Untuk Frontend

### Face Recognition

Data referensi pegawai:
- Foto referensi: `employees.reference_face_photo_path`
- Embedding referensi: `employees.face_embedding`
- Waktu registrasi wajah: `employees.face_registered_at`

Data hasil absensi:
- Similarity: `attendances.face_similarity`
- Verified: `attendances.is_face_verified`
- Error: `attendances.face_error_message`

Flow frontend:
1. Ambil kamera pegawai.
2. Kirim foto live ke backend.
3. Backend meneruskan ke FastAPI InsightFace.
4. Backend simpan hasil ke `attendances`.
5. Frontend tampilkan sukses/gagal berdasarkan status.

### Cloudflare R2

Path file yang tersimpan di DB:
- `employees.reference_face_photo_path`
- `leave_requests.attachment_path`
- `payrolls.slip_path`

Frontend sebaiknya tidak langsung upload ke R2 tanpa backend kecuali nanti dibuat signed upload URL. Untuk MVP aman: frontend upload ke backend, backend simpan file ke R2, lalu simpan path ke database.

## Data Demo Yang Sudah Disiapkan

Seeder menyediakan:
- 3 akun demo: pegawai, HRD, keuangan.
- 10 pegawai.
- Departemen HRD, Keuangan, Produksi, IT.
- 2 lokasi kerja dengan geofence.
- Kelas jabatan produksi, kantor, supervisor.
- Absensi hadir, terlambat, tugas luar, izin, cuti, sakit, alpa, rejected face, rejected location.
- Pengajuan cuti pending/approved/rejected.
- Pengajuan sakit dengan lampiran.
- Pengajuan lembur pending/approved/rejected.
- Payroll period, payroll, detail lembur, detail potongan, history payroll.
- Audit log.
- App settings untuk attendance, AI, payroll, currency.

## Checklist Integrasi Frontend

- Jangan hardcode role, status, gaji, lokasi, threshold AI, atau radius geofence.
- Ambil role dari auth user.
- Ambil master departemen, kelas jabatan, lokasi kerja dari API.
- Ambil status dashboard dari agregasi database.
- Tampilkan file R2 dari URL/path yang dikembalikan backend.
- Untuk payroll, tampilkan `gross_salary`, `total_deductions`, dan `take_home_pay`.
- Untuk absensi, tampilkan `face_similarity`, `is_face_verified`, `is_location_valid`, dan pesan error jika ada.
- Untuk pengajuan, tampilkan status history agar alur berjenjang bisa dilacak.
