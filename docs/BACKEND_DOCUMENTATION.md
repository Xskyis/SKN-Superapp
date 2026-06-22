# Backend Documentation - SKN Superapp HRIS

Dokumen ini menjelaskan backend yang sudah dibuat untuk project HRIS SKN Superapp. Tujuannya agar tim frontend memahami modul apa saja yang tersedia, endpoint mana yang dipakai, data apa yang dikirim, response apa yang diterima, dan flow bisnis yang harus diikuti.

Frontend saat ini memakai:

```text
Laravel Blade + Vite + Tailwind CSS + Axios
```

Backend saat ini memakai:

```text
Laravel 12
PostgreSQL Neon
Spatie Laravel Permission
Cloudflare R2
FastAPI Face Recognition / InsightFace buffalo_l
```

## Ringkasan Besar

Backend sudah disiapkan untuk memenuhi alur soal:

```text
HRD daftarkan pegawai + kelas jabatan
-> Pegawai login
-> Pegawai absen dengan geotag + face recognition
-> Pegawai ajukan cuti/sakit/lembur
-> HRD approve/reject dan koreksi absensi
-> Keuangan generate payroll
-> Dashboard HRD dan Keuangan tampil dari database
```

Backend sudah punya 70 route aktif. Endpoint JSON ditempatkan di `routes/web.php` dengan prefix `/api/...`, karena aplikasi memakai session auth Laravel, bukan SPA token auth.

## File Backend Penting

### Routes

```text
routes/web.php
```

Berisi semua route halaman dan endpoint JSON:

- `/login`
- `/logout`
- `/hrd/dashboard`
- `/hrd/pegawai`
- `/finance/dashboard`
- `/api/...`
- `/health`

### Controllers

```text
app/Http/Controllers/
```

Controller yang sudah dibuat:

| Controller | Fungsi |
|---|---|
| `AuthController` | Login, logout, user login saat ini |
| `HealthCheckController` | Cek app, database, R2 config, AI |
| `HrdDashboardController` | Data dashboard HRD |
| `FinanceDashboardController` | Data dashboard Keuangan |
| `EmployeeController` | CRUD pegawai |
| `EmployeeFaceReferenceController` | Upload foto referensi wajah + AI enroll |
| `DepartmentController` | CRUD departemen |
| `JobClassController` | CRUD kelas jabatan |
| `WorkLocationController` | CRUD lokasi kerja/geofence |
| `AttendanceController` | Check-in, check-out, riwayat absensi |
| `HrdAttendanceCorrectionController` | Koreksi absensi oleh HRD |
| `LeaveRequestController` | Pengajuan cuti/izin/sakit |
| `OvertimeRequestController` | Pengajuan lembur |
| `HrdVerificationController` | Approve/reject cuti/sakit/lembur |
| `AssignmentController` | CRUD penugasan/tugas luar |
| `AnnouncementController` | CRUD pengumuman |
| `PayrollSetupController` | Setup gaji, tarif lembur, potongan |
| `PayrollController` | Generate, list, detail, finalisasi payroll |
| `ExportController` | Export payroll CSV |
| `UserController` | List user, aktif/nonaktif akun |
| `NotificationController` | List notifikasi, tandai dibaca |

### Services

```text
app/Services/
```

| Service | Fungsi |
|---|---|
| `R2StorageService` | Upload file ke Cloudflare R2 dan ambil URL |
| `FaceRecognitionService` | Hit `/health`, `/enroll`, `/verify` ke FastAPI |
| `GeofencingService` | Hitung jarak dan validasi radius |
| `PayrollService` | Generate dan finalisasi payroll |
| `AuditLogService` | Simpan audit log perubahan penting |

### Models

```text
app/Models/
```

Model utama:

```text
User
Employee
Department
JobClass
WorkLocation
Attendance
LeaveRequest
OvertimeRequest
Assignment
Announcement
PayrollPeriod
Payroll
PayrollOvertime
PayrollDeduction
SalaryComponent
OvertimeRate
DeductionType
EmployeeDeduction
AuditLog
Notification
```

## Auth, Session, CSRF

Karena endpoint API berada di `web.php`, semua request memakai:

```text
Laravel session auth
CSRF token
```

Layout sudah diberi:

```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

Axios sudah otomatis mengirim:

```js
X-Requested-With: XMLHttpRequest
X-CSRF-TOKEN: token dari meta tag
```

Untuk request `POST`, `PATCH`, `PUT`, dan `DELETE`, frontend harus memakai Axios dari app ini atau menyertakan token CSRF.

## Role Akses

Role yang digunakan:

| Role | Akses |
|---|---|
| `pegawai` | Absensi, riwayat absensi, pengajuan cuti/sakit/lembur |
| `hrd` | Dashboard HRD, master pegawai, master HRD, verifikasi, penugasan, pengumuman |
| `keuangan` | Dashboard Keuangan, payroll setup, payroll generate, finalisasi, export |

Akun demo dari seeder:

| Role | Email | Password |
|---|---|---|
| Pegawai | `pegawai@demo.com` | `password` |
| HRD | `hrd@demo.com` | `password` |
| Keuangan | `keuangan@demo.com` | `password` |

## Endpoint Auth

### `GET /login`

Menampilkan form login.

### `POST /login`

Login user.

Request:

```json
{
  "email": "hrd@demo.com",
  "password": "password",
  "remember": false
}
```

Behavior:

- Jika sukses, session dibuat.
- Jika request dari browser biasa, user diarahkan sesuai role.
- Jika request `expectsJson`, response berupa JSON user.

Redirect role:

| Role | Redirect |
|---|---|
| `hrd` | `/hrd/dashboard` |
| `keuangan` | `/finance/dashboard` |
| `pegawai` | `/pegawai/attendance` |

### `POST /logout`

Logout user dan hapus session.

### `GET /api/me`

Mengambil user login saat ini.

Response:

```json
{
  "user": {
    "id": 1,
    "name": "HRD Demo",
    "email": "hrd@demo.com",
    "roles": ["hrd"],
    "employee": null
  }
}
```

## Healthcheck

### `GET /health`

Mengecek kesiapan backend.

Response:

```json
{
  "status": "ok",
  "checks": {
    "app": true,
    "database": true,
    "r2_configured": true,
    "ai": true
  }
}
```

Dipakai untuk:

- cek deploy publik
- cek database Neon
- cek AI service hidup
- cek config R2 tersedia

## HRD Dashboard

### `GET /hrd/dashboard`

Halaman Blade dashboard HRD.

### `GET /api/hrd/dashboard`

Data dashboard HRD dari database.

Query optional:

```text
date=2026-06-22
```

Response utama:

```json
{
  "stats": {
    "date": "2026-06-22",
    "total_employees": 10,
    "present_today": 2,
    "late_today": 1,
    "field_duty_today": 1,
    "leave_today": 1,
    "sick_today": 1,
    "permission_today": 1,
    "rejected_face_today": 1,
    "rejected_location_today": 2,
    "pending_requests": 2
  },
  "pendingLeaveRequests": [],
  "pendingOvertimeRequests": []
}
```

Frontend memakai ini untuk mengganti angka hardcode di dashboard HRD.

## Master Pegawai

### `GET /hrd/pegawai`

Halaman Blade pegawai HRD.

### `GET /api/hrd/employees`

List pegawai dengan relasi:

- user dan role
- departemen
- kelas jabatan
- lokasi kerja

Query optional:

```text
search=SKN0001
department_id=1
per_page=15
```

Response:

```json
{
  "employees": {
    "data": [
      {
        "id": 1,
        "nik": "SKN0001",
        "name": "Pegawai Demo",
        "email": "skn0001@skn.test",
        "status": "active",
        "department": {},
        "job_class": {},
        "work_location": {}
      }
    ]
  },
  "masters": {
    "departments": [],
    "job_classes": [],
    "work_locations": []
  }
}
```

### `POST /api/hrd/employees`

Tambah pegawai.

Request:

```json
{
  "nik": "SKN0011",
  "name": "Pegawai Baru",
  "email": "pegawai.baru@skn.test",
  "phone": "08123456789",
  "department_id": 1,
  "job_class_id": 1,
  "work_location_id": 1,
  "employment_type": "office",
  "status": "active",
  "create_user": true,
  "login_email": "pegawai.baru@demo.com",
  "password": "password"
}
```

Catatan:

- `create_user=true` membuat akun login untuk pegawai.
- Akun baru otomatis diberi role `pegawai`.

### `GET /api/hrd/employees/{employee}`

Detail pegawai.

### `PATCH /api/hrd/employees/{employee}`

Update pegawai.

Payload mirip dengan create.

### `DELETE /api/hrd/employees/{employee}`

Menonaktifkan pegawai:

- `status` menjadi `inactive`
- data soft deleted

## Master Departemen

### `GET /api/hrd/departments`

List departemen.

### `POST /api/hrd/departments`

Request:

```json
{
  "code": "OPS",
  "name": "Operasional",
  "description": "Departemen operasional",
  "is_active": true
}
```

### `PATCH /api/hrd/departments/{department}`

Update departemen.

### `DELETE /api/hrd/departments/{department}`

Nonaktifkan departemen.

## Master Kelas Jabatan

### `GET /api/hrd/job-classes`

List kelas jabatan.

### `POST /api/hrd/job-classes`

Request:

```json
{
  "code": "STAFF",
  "name": "Staff",
  "min_salary": 4500000,
  "max_salary": 6000000,
  "default_allowance": 250000,
  "description": "Kelas jabatan staff",
  "is_active": true
}
```

### `PATCH /api/hrd/job-classes/{job_class}`

Update kelas jabatan.

### `DELETE /api/hrd/job-classes/{job_class}`

Nonaktifkan kelas jabatan.

## Master Lokasi Kerja

### `GET /api/hrd/work-locations`

List lokasi kerja.

### `POST /api/hrd/work-locations`

Request:

```json
{
  "code": "HQ",
  "name": "Kantor Pusat",
  "address": "Jakarta",
  "latitude": -6.2000000,
  "longitude": 106.8166660,
  "radius_meters": 100,
  "is_active": true
}
```

Field ini dipakai oleh geofencing absensi.

## Face Reference Pegawai

### `POST /api/hrd/employees/{employee}/face-reference`

Upload foto referensi wajah pegawai.

Request:

```text
multipart/form-data
photo: file image
```

Flow backend:

```text
1. Frontend upload file image ke backend
2. Backend upload file ke Cloudflare R2
3. Backend kirim file ke AI /enroll
4. Backend simpan reference_face_photo_path
5. Backend simpan face_embedding
6. Backend simpan face_registered_at
7. Backend simpan audit log
```

Response:

```json
{
  "message": "Foto referensi wajah tersimpan.",
  "employee": {},
  "photo_url": "https://pub-xxx.r2.dev/...",
  "ai": {
    "success": true,
    "face_detected": true
  }
}
```

Catatan untuk FE:

- Pakai foto wajah jelas, bukan foto dokumen.
- Kalau AI response `No face detected`, tampilkan error ke user.

## Absensi Pegawai

### `GET /api/attendance/history`

Riwayat absensi pegawai login.

Hanya role `pegawai`.

### `POST /api/attendance/check-in`

Check-in pegawai.

Request:

```text
multipart/form-data
attendance_date: optional, date
latitude: required
longitude: required
assignment_id: optional
photo: required image
```

Flow backend:

```text
1. Ambil employee dari user login
2. Validasi lokasi kerja atau assignment tugas luar
3. Kirim foto live ke AI /verify
4. Hitung status absensi
5. Simpan attendance
6. Simpan audit log
```

Status yang mungkin:

| Status | Arti |
|---|---|
| `present` | Hadir normal |
| `late` | Terlambat |
| `field_duty` | Tugas luar |
| `rejected_face` | Wajah tidak cocok |
| `rejected_location` | Lokasi di luar radius |

Response:

```json
{
  "message": "Check-in diproses.",
  "attendance": {
    "status": "present",
    "face_similarity": 92.1,
    "is_face_verified": true,
    "is_location_valid": true,
    "distance_meters": 35
  }
}
```

### `POST /api/attendance/check-out`

Check-out pegawai.

Request:

```json
{
  "attendance_date": "2026-06-22",
  "latitude": -6.2,
  "longitude": 106.8
}
```

### `PATCH /api/hrd/attendances/{attendance}/correct`

Koreksi absensi oleh HRD.

Request:

```json
{
  "status": "present",
  "late_minutes": 0,
  "correction_note": "Dikoreksi karena GPS sempat tidak stabil."
}
```

## Pengajuan Cuti, Izin, Sakit

### `GET /api/leave-requests`

Riwayat pengajuan pegawai login.

### `POST /api/leave-requests`

Request:

```text
multipart/form-data
type: permission | leave | sick
start_date: date
end_date: date
reason: string
attachment: optional file
```

Untuk `type=sick`, frontend sebaiknya mewajibkan lampiran surat sakit.

Response:

```json
{
  "message": "Pengajuan terkirim.",
  "leave_request": {
    "type": "sick",
    "status": "pending",
    "attachment_path": "leave-attachments/..."
  }
}
```

### `GET /api/hrd/leave-requests`

List pengajuan untuk HRD.

### `POST /api/hrd/leave-requests/{leaveRequest}/approve`

Approve pengajuan.

Request:

```json
{
  "note": "Disetujui."
}
```

### `POST /api/hrd/leave-requests/{leaveRequest}/reject`

Reject pengajuan.

Request:

```json
{
  "note": "Jadwal produksi penuh."
}
```

Backend akan:

- update `leave_requests.status`
- isi `verified_by`
- isi `verified_at`
- simpan `leave_request_status_histories`
- simpan `audit_logs`

## Pengajuan Lembur

### `GET /api/overtime-requests`

Riwayat lembur pegawai login.

### `POST /api/overtime-requests`

Request:

```json
{
  "overtime_date": "2026-06-22",
  "start_time": "18:00",
  "end_time": "20:00",
  "reason": "Perbaikan line produksi"
}
```

Backend menghitung `hours` otomatis dari start/end.

### `GET /api/hrd/overtime-requests`

List pengajuan lembur untuk HRD.

### `POST /api/hrd/overtime-requests/{overtimeRequest}/approve`

Approve lembur.

### `POST /api/hrd/overtime-requests/{overtimeRequest}/reject`

Reject lembur.

Catatan penting:

```text
Payroll hanya menghitung overtime_requests yang statusnya approved.
```

## Penugasan

### `GET /api/hrd/assignments`

List penugasan.

### `POST /api/hrd/assignments`

Request:

```json
{
  "employee_id": 1,
  "department_id": 1,
  "title": "Kunjungan Vendor",
  "description": "Tugas luar ke vendor.",
  "type": "field_duty",
  "start_date": "2026-06-22",
  "end_date": "2026-06-22",
  "latitude": -6.32,
  "longitude": 107.17,
  "radius_meters": 300,
  "status": "published"
}
```

Untuk tugas luar, frontend sebaiknya mengisi:

- `type=field_duty`
- `latitude`
- `longitude`
- `radius_meters`

## Pengumuman

### `GET /api/hrd/announcements`

List pengumuman.

### `POST /api/hrd/announcements`

Request:

```json
{
  "title": "Jadwal Shift",
  "content": "Jadwal shift minggu ini sudah diperbarui.",
  "audience": "all",
  "published_at": "2026-06-22 08:00:00",
  "expires_at": "2026-06-30 23:59:59",
  "is_active": true
}
```

Audience:

```text
all
employee
hrd
finance
```

## Dashboard Keuangan

### `GET /finance/dashboard`

Halaman Blade dashboard keuangan.

### `GET /api/finance/dashboard`

Data dashboard keuangan.

Query optional:

```text
period=2026-06
```

Response:

```json
{
  "stats": {
    "period": "2026-06",
    "total_base_salary": 22500000,
    "total_allowance": 1250000,
    "total_overtime_pay": 78035,
    "total_deductions": 925000,
    "total_take_home_pay": 22903035,
    "payroll_count": 5,
    "final_count": 1
  }
}
```

## Payroll Setup

### Salary Components

`GET /api/finance/salary-components`

List komponen gaji.

`POST /api/finance/salary-components`

Request:

```json
{
  "employee_id": 1,
  "period": "2026-06",
  "base_salary": 5000000,
  "fixed_allowance": 250000,
  "bpjs_health_deduction": 50000,
  "bpjs_employment_deduction": 100000,
  "pph21_deduction": 0,
  "late_deduction": 15000,
  "loan_deduction": 100000,
  "other_deduction": 0,
  "notes": "Komponen gaji Juni"
}
```

### Overtime Rates

`GET /api/finance/overtime-rates`

`POST /api/finance/overtime-rates`

Request:

```json
{
  "job_class_id": null,
  "name": "Rumus 1/173 Default",
  "calculation_type": "monthly_salary_divisor",
  "salary_divisor": 173,
  "multiplier": 1.5,
  "effective_from": "2026-06-01",
  "is_active": true
}
```

### Deduction Types

`GET /api/finance/deduction-types`

`POST /api/finance/deduction-types`

Request:

```json
{
  "code": "BPJS-KES",
  "name": "BPJS Kesehatan",
  "category": "bpjs_health",
  "calculation_type": "percentage",
  "percentage": 1,
  "is_active": true
}
```

### Employee Deductions

`GET /api/finance/employee-deductions`

`POST /api/finance/employee-deductions`

Request:

```json
{
  "employee_id": 1,
  "deduction_type_id": 5,
  "period": "2026-06",
  "amount": 100000,
  "notes": "Pinjaman karyawan"
}
```

## Payroll Generate dan Finalisasi

### `GET /api/finance/payroll-periods`

List periode payroll.

### `GET /api/finance/payrolls`

Query:

```text
period=2026-06
per_page=15
```

### `POST /api/finance/payrolls/generate`

Generate payroll.

Request:

```json
{
  "period": "2026-06",
  "employee_id": null
}
```

Catatan:

- Jika `employee_id=null`, payroll digenerate untuk semua pegawai aktif.
- Jika `employee_id` diisi, hanya pegawai itu yang digenerate.
- Lembur yang dihitung hanya status `approved`.
- Keterlambatan dari `attendances.late_minutes` masuk potongan.

Rumus:

```text
gross_salary = base_salary + fixed_allowance + overtime_pay
take_home_pay = gross_salary - total_deductions
```

### `GET /api/finance/payrolls/{payroll}`

Detail payroll, termasuk:

- employee
- period
- overtime detail
- deduction detail
- status history

### `POST /api/finance/payrolls/{payroll}/finalize`

Finalisasi payroll.

Backend akan:

- set `status=final`
- set `finalized_by`
- set `finalized_at`
- isi `slip_path` jika kosong
- simpan `payroll_status_histories`
- simpan audit log

## Export

### `GET /api/finance/exports/payroll.csv`

Query:

```text
period=2026-06
```

Response:

```text
Content-Type: text/csv
Content-Disposition: attachment; filename="payroll-2026-06.csv"
```

Ini memenuhi jalur bonus export rekap payroll. Untuk PDF/Excel penuh bisa dikembangkan setelah MVP utama stabil.

## User Management

### `GET /api/users`

List user untuk HRD/Keuangan.

### `PATCH /api/users/{user}/status`

Aktif/nonaktif akun.

Request:

```json
{
  "is_active": false
}
```

## Notifikasi

### `GET /api/notifications`

List notifikasi user login.

Response:

```json
{
  "notifications": {},
  "unread_count": 3
}
```

### `PATCH /api/notifications/{notification}/read`

Tandai notifikasi dibaca.

## File Upload

Endpoint yang menerima file:

| Endpoint | Field file | Storage |
|---|---|---|
| `/api/hrd/employees/{employee}/face-reference` | `photo` | R2 |
| `/api/attendance/check-in` | `photo` | Tidak disimpan permanen saat ini, dipakai untuk AI verify |
| `/api/leave-requests` | `attachment` | R2 |

Frontend harus mengirim:

```text
multipart/form-data
```

Contoh Axios:

```js
const form = new FormData();
form.append('photo', file);

await axios.post('/api/hrd/employees/1/face-reference', form, {
  headers: { 'Content-Type': 'multipart/form-data' },
});
```

## AI Integration

Backend memakai:

```text
AI_SERVICE_URL / FACE_API_URL
AI_SERVICE_API_KEY / FACE_API_KEY
FACE_MATCH_THRESHOLD
```

Endpoint AI:

```text
GET  /health
POST /enroll
POST /verify
```

Service backend:

```text
app/Services/FaceRecognitionService.php
```

Header API key:

```text
x-api-key: <FACE_API_KEY>
```

Verify mengirim:

```text
image
reference_embedding
threshold
```

## R2 Integration

Backend memakai:

```text
app/Services/R2StorageService.php
```

Config:

```text
config/filesystems.php
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID
AWS_SECRET_ACCESS_KEY
AWS_BUCKET
AWS_ENDPOINT
AWS_URL
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Database hanya menyimpan path:

```text
employees.reference_face_photo_path
leave_requests.attachment_path
payrolls.slip_path
```

## Audit Log dan Status History

Audit log disimpan saat:

- pegawai dibuat/update/delete
- face reference enrolled
- attendance check-in/check-out/corrected
- leave request submitted/approved/rejected
- overtime request submitted/approved/rejected
- payroll generated/finalized

Tabel:

```text
audit_logs
leave_request_status_histories
overtime_request_status_histories
payroll_status_histories
```

Frontend bisa menampilkan timeline status dari relation `histories`.

## Status yang Dipakai Frontend

### Employee Status

```text
active
inactive
suspended
```

### Attendance Status

```text
present
late
permission
leave
sick
field_duty
absent
rejected_face
rejected_location
outside_radius
```

### Request Status

```text
pending
approved
rejected
```

### Assignment Status

```text
draft
published
completed
cancelled
```

### Payroll Status

```text
draft
final
```

### Payroll Period Status

```text
draft
processed
finalized
paid
```

## Checklist Untuk Frontend

Frontend perlu melakukan ini:

1. Ganti data hardcode dashboard HRD dengan `/api/hrd/dashboard`.
2. Ganti tabel pegawai hardcode dengan `/api/hrd/employees`.
3. Form tambah pegawai kirim ke `POST /api/hrd/employees`.
4. Upload foto wajah pegawai kirim ke `POST /api/hrd/employees/{employee}/face-reference`.
5. Halaman absensi pegawai kirim lokasi dan foto ke `POST /api/attendance/check-in`.
6. Tombol pulang kirim ke `POST /api/attendance/check-out`.
7. Form cuti/izin/sakit kirim ke `POST /api/leave-requests`.
8. Form lembur kirim ke `POST /api/overtime-requests`.
9. Tombol approve/reject HRD panggil endpoint verifikasi.
10. Dashboard keuangan ambil dari `/api/finance/dashboard`.
11. Payroll generate panggil `/api/finance/payrolls/generate`.
12. Export payroll pakai `/api/finance/exports/payroll.csv`.

## Yang Jangan Dihitung Di Frontend

Frontend tidak perlu menghitung:

- gaji
- honor lembur
- potongan
- geofence distance
- face similarity
- status final absensi
- status final payroll

Semua logic itu sudah di backend.

## Cara Cepat Test Manual

Login:

```text
/login
```

Health:

```text
/health
```

HRD:

```text
/hrd/dashboard
/hrd/pegawai
/api/hrd/dashboard
/api/hrd/employees
```

Keuangan:

```text
/finance/dashboard
/api/finance/dashboard
/api/finance/payrolls
```

Pegawai:

```text
/api/attendance/history
/api/leave-requests
/api/overtime-requests
```

## Verifikasi Terakhir

Backend terakhir sudah diverifikasi dengan:

```text
php artisan test
npm run build
php artisan route:list
php artisan migrate:status
composer validate
AI /health
```

Hasil saat terakhir dicek:

```text
Tests PASS
Vite build PASS
Route aktif 70
Migration semua Ran
Composer valid
AI buffalo_l loaded
Storage default s3
```
