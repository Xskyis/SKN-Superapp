# Backend Endpoint Map

Dokumen ini adalah pegangan frontend untuk memakai modul backend HRIS SKN Superapp. Frontend saat ini memakai Laravel Blade + Vite + Tailwind, jadi endpoint di bawah berjalan dengan session auth Laravel.

## Auth

| Method | URL | Fungsi |
|---|---|---|
| GET | `/login` | Form login |
| POST | `/login` | Login user |
| POST | `/logout` | Logout user |
| GET | `/api/me` | Profil user login + role + employee |
| GET | `/health` | Healthcheck app, database, R2 config, AI |

## HRD

| Method | URL | Fungsi |
|---|---|---|
| GET | `/hrd/dashboard` | Halaman dashboard HRD |
| GET | `/hrd/pegawai` | Halaman pegawai HRD |
| GET | `/api/hrd/dashboard` | Data dashboard HRD |

## Master Pegawai

| Method | URL | Fungsi |
|---|---|---|
| GET | `/api/hrd/employees` | List pegawai |
| POST | `/api/hrd/employees` | Tambah pegawai |
| GET | `/api/hrd/employees/{employee}` | Detail pegawai |
| PATCH/PUT | `/api/hrd/employees/{employee}` | Update pegawai |
| DELETE | `/api/hrd/employees/{employee}` | Nonaktifkan pegawai |
| POST | `/api/hrd/employees/{employee}/face-reference` | Upload foto wajah, R2 upload, AI enroll |

## Master HRD

| Method | URL | Fungsi |
|---|---|---|
| GET/POST | `/api/hrd/departments` | List/tambah departemen |
| PATCH/DELETE | `/api/hrd/departments/{department}` | Update/nonaktif departemen |
| GET/POST | `/api/hrd/job-classes` | List/tambah kelas jabatan |
| PATCH/DELETE | `/api/hrd/job-classes/{job_class}` | Update/nonaktif kelas jabatan |
| GET/POST | `/api/hrd/work-locations` | List/tambah lokasi kerja |
| PATCH/DELETE | `/api/hrd/work-locations/{work_location}` | Update/nonaktif lokasi kerja |

## Absensi

| Method | URL | Fungsi |
|---|---|---|
| GET | `/api/attendance/history` | Riwayat absensi pegawai login |
| POST | `/api/attendance/check-in` | Check-in + geofencing + AI verify |
| POST | `/api/attendance/check-out` | Check-out |
| PATCH | `/api/hrd/attendances/{attendance}/correct` | Koreksi absensi oleh HRD |

## Pengajuan dan Verifikasi

| Method | URL | Fungsi |
|---|---|---|
| GET | `/api/leave-requests` | Riwayat cuti/izin/sakit pegawai login |
| POST | `/api/leave-requests` | Ajukan cuti/izin/sakit |
| GET | `/api/overtime-requests` | Riwayat lembur pegawai login |
| POST | `/api/overtime-requests` | Ajukan lembur |
| GET | `/api/hrd/leave-requests` | List pengajuan cuti/izin/sakit untuk HRD |
| POST | `/api/hrd/leave-requests/{leaveRequest}/approve` | Approve pengajuan |
| POST | `/api/hrd/leave-requests/{leaveRequest}/reject` | Reject pengajuan |
| GET | `/api/hrd/overtime-requests` | List pengajuan lembur untuk HRD |
| POST | `/api/hrd/overtime-requests/{overtimeRequest}/approve` | Approve lembur |
| POST | `/api/hrd/overtime-requests/{overtimeRequest}/reject` | Reject lembur |

## Penugasan dan Pengumuman

| Method | URL | Fungsi |
|---|---|---|
| GET/POST | `/api/hrd/assignments` | List/tambah penugasan |
| PATCH/DELETE | `/api/hrd/assignments/{assignment}` | Update/batalkan penugasan |
| GET/POST | `/api/hrd/announcements` | List/tambah pengumuman |
| PATCH/DELETE | `/api/hrd/announcements/{announcement}` | Update/nonaktif pengumuman |

## Keuangan dan Payroll

| Method | URL | Fungsi |
|---|---|---|
| GET | `/finance/dashboard` | Halaman dashboard keuangan |
| GET | `/api/finance/dashboard` | Data dashboard keuangan |
| GET | `/api/finance/payroll-periods` | List periode payroll |
| GET | `/api/finance/payrolls` | List payroll |
| GET | `/api/finance/payrolls/{payroll}` | Detail payroll |
| POST | `/api/finance/payrolls/generate` | Generate payroll |
| POST | `/api/finance/payrolls/{payroll}/finalize` | Finalisasi payroll |
| GET/POST | `/api/finance/salary-components` | List/simpan komponen gaji |
| GET/POST | `/api/finance/overtime-rates` | List/simpan tarif lembur |
| GET/POST | `/api/finance/deduction-types` | List/simpan jenis potongan |
| GET/POST | `/api/finance/employee-deductions` | List/simpan potongan pegawai |
| GET | `/api/finance/exports/payroll.csv` | Export payroll CSV |

## User dan Notifikasi

| Method | URL | Fungsi |
|---|---|---|
| GET | `/api/users` | List user untuk HRD/Keuangan |
| PATCH | `/api/users/{user}/status` | Aktif/nonaktif user |
| GET | `/api/notifications` | Notifikasi user login |
| PATCH | `/api/notifications/{notification}/read` | Tandai notifikasi dibaca |

## Catatan Frontend

- Semua endpoint `POST`, `PATCH`, `PUT`, `DELETE` memakai CSRF Laravel karena route berada di `web.php`.
- Untuk Axios dari Blade, pastikan token CSRF tersedia dari layout atau form `@csrf`.
- File upload pakai `multipart/form-data`.
- Logic berat seperti payroll, AI, dan geofencing tetap di backend.
