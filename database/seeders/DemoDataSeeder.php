<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\AppSetting;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobClass;
use App\Models\LeaveRequestStatusHistory;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\OvertimeRequestStatusHistory;
use App\Models\Payroll;
use App\Models\PayrollDeduction;
use App\Models\PayrollOvertime;
use App\Models\PayrollPeriod;
use App\Models\PayrollStatusHistory;
use App\Models\User;
use App\Models\WorkLocation;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $users = $this->seedUsers();
            $departments = $this->seedDepartments();
            $jobClasses = $this->seedJobClasses();
            $locations = $this->seedWorkLocations();
            $this->seedSettings();
            $employees = $this->seedEmployees($users, $departments, $jobClasses, $locations);
            $assignment = $this->seedAssignmentsAndAnnouncements($users, $employees, $departments);
            $this->seedAttendances($users, $employees, $locations, $assignment);
            $requests = $this->seedRequests($users, $employees);
            $this->seedPayroll($users, $employees, $jobClasses, $requests);
            $this->seedAuditLogs($users, $employees);
        });
    }

    private function seedUsers(): array
    {
        $password = Hash::make('password');

        $pegawai = User::updateOrCreate(
            ['email' => 'pegawai@demo.com'],
            ['name' => 'Pegawai Demo', 'password' => $password, 'is_active' => 'true']
        );
        $pegawai->syncRoles(['pegawai']);

        $hrd = User::updateOrCreate(
            ['email' => 'hrd@demo.com'],
            ['name' => 'HRD Demo', 'password' => $password, 'is_active' => 'true']
        );
        $hrd->syncRoles(['hrd']);

        $keuangan = User::updateOrCreate(
            ['email' => 'keuangan@demo.com'],
            ['name' => 'Keuangan Demo', 'password' => $password, 'is_active' => 'true']
        );
        $keuangan->syncRoles(['keuangan']);

        return compact('pegawai', 'hrd', 'keuangan');
    }

    private function seedDepartments(): array
    {
        $items = [
            'HRD' => 'Departemen HRD',
            'FIN' => 'Departemen Keuangan',
            'PRD' => 'Produksi',
            'IT' => 'Information Technology',
        ];

        $departments = [];
        foreach ($items as $code => $name) {
            $departments[$code] = Department::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'is_active' => 'true']
            );
        }

        return $departments;
    }

    private function seedJobClasses(): array
    {
        $items = [
            'PROD-STF' => ['Staff Produksi', 4500000, 5500000, 250000],
            'OFF-STF' => ['Staff Kantor', 5500000, 7000000, 500000],
            'SPV' => ['Supervisor', 8500000, 11000000, 1000000],
        ];

        $classes = [];
        foreach ($items as $code => [$name, $min, $max, $allowance]) {
            $classes[$code] = JobClass::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'min_salary' => $min,
                    'max_salary' => $max,
                    'default_allowance' => $allowance,
                    'is_active' => 'true',
                ]
            );
        }

        return $classes;
    }

    private function seedWorkLocations(): array
    {
        $items = [
            'HQ' => ['Kantor Pusat', 'Jl. Sudirman Kav. 1, Jakarta', -6.2000000, 106.8166660, 100],
            'FACTORY' => ['Pabrik Produksi', 'Kawasan Industri Cikarang', -6.3000000, 107.1500000, 150],
        ];

        $locations = [];
        foreach ($items as $code => [$name, $address, $lat, $lng, $radius]) {
            $locations[$code] = WorkLocation::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'address' => $address,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'radius_meters' => $radius,
                    'is_active' => 'true',
                ]
            );
        }

        return $locations;
    }

    private function seedSettings(): void
    {
        $settings = [
            ['attendance', 'attendance_start_time', '08:00', 'time', 'Jam mulai kerja normal'],
            ['attendance', 'attendance_end_time', '17:00', 'time', 'Jam selesai kerja normal'],
            ['attendance', 'late_tolerance_minutes', '15', 'integer', 'Toleransi keterlambatan'],
            ['attendance', 'default_geofence_radius_meter', '100', 'integer', 'Radius default geofencing'],
            ['ai', 'face_similarity_threshold', '0.45', 'decimal', 'Ambang cosine similarity face recognition'],
            ['payroll', 'overtime_formula', '1/173', 'string', 'Rumus dasar upah lembur per jam'],
            ['system', 'currency', 'IDR', 'string', 'Mata uang payroll'],
        ];

        foreach ($settings as [$group, $key, $value, $type, $description]) {
            AppSetting::updateOrCreate(
                ['group' => $group, 'key' => $key],
                compact('value', 'type', 'description')
            );
        }
    }

    private function seedEmployees(array $users, array $departments, array $jobClasses, array $locations): array
    {
        $employees = [];
        $seed = [
            ['SKN0001', 'Pegawai Demo', $users['pegawai']->id, 'PRD', 'PROD-STF', 'FACTORY', 'production_shift'],
            ['SKN0002', 'Budi Produksi', null, 'PRD', 'PROD-STF', 'FACTORY', 'production_shift'],
            ['SKN0003', 'Siti Produksi', null, 'PRD', 'PROD-STF', 'FACTORY', 'production_shift'],
            ['SKN0004', 'Raka Produksi', null, 'PRD', 'PROD-STF', 'FACTORY', 'production_shift'],
            ['SKN0005', 'Dewi Kantor', null, 'IT', 'OFF-STF', 'HQ', 'office'],
            ['SKN0006', 'Agus Kantor', null, 'IT', 'OFF-STF', 'HQ', 'office'],
            ['SKN0007', 'Nina HRD', null, 'HRD', 'OFF-STF', 'HQ', 'office'],
            ['SKN0008', 'Tono Keuangan', null, 'FIN', 'OFF-STF', 'HQ', 'office'],
            ['SKN0009', 'Maya Supervisor', null, 'PRD', 'SPV', 'FACTORY', 'production_shift'],
            ['SKN0010', 'Fajar Supervisor', null, 'IT', 'SPV', 'HQ', 'office'],
        ];

        foreach ($seed as $index => [$nik, $name, $userId, $department, $jobClass, $location, $employmentType]) {
            $employee = Employee::updateOrCreate(
                ['nik' => $nik],
                [
                    'user_id' => $userId,
                    'department_id' => $departments[$department]->id,
                    'job_class_id' => $jobClasses[$jobClass]->id,
                    'work_location_id' => $locations[$location]->id,
                    'name' => $name,
                    'email' => strtolower($nik).'@skn.test',
                    'employment_type' => $employmentType,
                    'status' => 'active',
                    'reference_face_photo_path' => "employees/reference-faces/{$nik}.jpg",
                    'face_embedding' => $this->dummyEmbedding($index),
                    'face_registered_at' => now(),
                ]
            );

            $employees[$nik] = $employee;
        }

        return $employees;
    }

    private function seedAssignmentsAndAnnouncements(array $users, array $employees, array $departments): Assignment
    {
        Announcement::updateOrCreate(
            ['title' => 'Pengumuman Jadwal Shift Mingguan'],
            [
                'created_by' => $users['hrd']->id,
                'content' => 'Jadwal shift produksi minggu ini telah diperbarui.',
                'audience' => 'all',
                'published_at' => now(),
                'is_active' => 'true',
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Batas Pengajuan Lembur'],
            [
                'created_by' => $users['hrd']->id,
                'content' => 'Pengajuan lembur harus masuk maksimal H+1 setelah pekerjaan selesai.',
                'audience' => 'employee',
                'published_at' => now(),
                'is_active' => 'true',
            ]
        );

        $fieldDuty = Assignment::updateOrCreate(
            ['title' => 'Kunjungan Vendor Cikarang'],
            [
                'employee_id' => $employees['SKN0001']->id,
                'department_id' => $departments['PRD']->id,
                'created_by' => $users['hrd']->id,
                'description' => 'Tugas luar untuk verifikasi komponen dari vendor.',
                'type' => 'field_duty',
                'start_date' => now()->toDateString(),
                'end_date' => now()->toDateString(),
                'latitude' => -6.3200000,
                'longitude' => 107.1700000,
                'radius_meters' => 300,
                'status' => 'published',
            ]
        );

        Assignment::updateOrCreate(
            ['title' => 'Briefing Keselamatan Produksi'],
            [
                'employee_id' => null,
                'department_id' => $departments['PRD']->id,
                'created_by' => $users['hrd']->id,
                'description' => 'Briefing keselamatan untuk seluruh tim produksi.',
                'type' => 'general',
                'start_date' => now()->addDay()->toDateString(),
                'end_date' => now()->addDay()->toDateString(),
                'status' => 'published',
            ]
        );

        return $fieldDuty;
    }

    private function seedAttendances(array $users, array $employees, array $locations, Assignment $assignment): void
    {
        $today = Carbon::today();
        $scenarios = [
            ['SKN0001', 0, 'present', '07:55', '17:05', true, true, 94.50, 0, null],
            ['SKN0002', 0, 'late', '08:28', '17:10', true, true, 91.20, 13, null],
            ['SKN0003', 0, 'rejected_face', '07:58', null, true, false, 31.10, 0, null],
            ['SKN0004', 0, 'rejected_location', '08:02', null, false, true, 90.00, 0, null],
            ['SKN0001', -1, 'field_duty', '09:00', '16:00', true, true, 93.30, 0, $assignment->id],
            ['SKN0005', -1, 'permission', null, null, false, false, null, 0, null],
            ['SKN0006', -1, 'leave', null, null, false, false, null, 0, null],
            ['SKN0007', -1, 'sick', null, null, false, false, null, 0, null],
            ['SKN0008', -2, 'outside_radius', '08:01', null, false, true, 89.00, 0, null],
            ['SKN0009', -2, 'absent', null, null, false, false, null, 0, null],
            ['SKN0010', -3, 'present', '07:50', '17:00', true, true, 96.00, 0, null],
            ['SKN0002', -3, 'late', '08:40', '17:20', true, true, 92.00, 25, null],
        ];

        foreach ($scenarios as [$nik, $dayOffset, $status, $in, $out, $locationValid, $faceVerified, $similarity, $lateMinutes, $assignmentId]) {
            $employee = $employees[$nik];
            $location = $employee->workLocation;
            $date = $today->copy()->addDays($dayOffset);

            Attendance::updateOrCreate(
                ['employee_id' => $employee->id, 'attendance_date' => $date->toDateString()],
                [
                    'work_location_id' => $location->id,
                    'assignment_id' => $assignmentId,
                    'check_in_at' => $in ? $date->copy()->setTimeFromTimeString($in) : null,
                    'check_out_at' => $out ? $date->copy()->setTimeFromTimeString($out) : null,
                    'check_in_latitude' => $locationValid ? $location->latitude : $location->latitude + 0.05,
                    'check_in_longitude' => $locationValid ? $location->longitude : $location->longitude + 0.05,
                    'check_out_latitude' => $out ? $location->latitude : null,
                    'check_out_longitude' => $out ? $location->longitude : null,
                    'distance_meters' => $locationValid ? 35 : 7800,
                    'face_similarity' => $similarity,
                    'status' => $status,
                    'late_minutes' => $lateMinutes,
                    'is_location_valid' => $locationValid ? 'true' : 'false',
                    'is_face_verified' => $faceVerified ? 'true' : 'false',
                    'is_anomaly' => in_array($status, ['outside_radius', 'rejected_face', 'rejected_location'], true) ? 'true' : 'false',
                    'anomaly_reason' => match ($status) {
                        'rejected_face' => 'Wajah tidak melewati threshold verifikasi.',
                        'rejected_location', 'outside_radius' => 'Lokasi berada di luar radius kerja.',
                        default => null,
                    },
                    'face_error_message' => $status === 'rejected_face' ? 'Similarity di bawah threshold.' : null,
                    'location_error_message' => in_array($status, ['rejected_location', 'outside_radius'], true) ? 'GPS di luar geofence.' : null,
                    'note' => $status === 'field_duty' ? 'Absensi tugas luar berdasarkan penugasan HRD.' : null,
                ]
            );
        }
    }

    private function seedRequests(array $users, array $employees): array
    {
        $hrdId = $users['hrd']->id;
        $today = Carbon::today();

        $leaveRequests = [
            ['SKN0001', 'leave', 3, 4, 'pending', null, null, 'Cuti keluarga', null],
            ['SKN0002', 'leave', -4, -3, 'approved', $hrdId, now()->subDays(5), 'Cuti tahunan disetujui.', null],
            ['SKN0003', 'leave', 5, 6, 'rejected', $hrdId, now()->subDay(), 'Jadwal produksi penuh.', null],
            ['SKN0007', 'sick', -1, -1, 'approved', $hrdId, now()->subDay(), 'Surat sakit valid.', 'leave-attachments/sick-skn0007.pdf'],
            ['SKN0005', 'permission', 1, 1, 'pending', null, null, 'Izin urusan keluarga.', null],
        ];

        foreach ($leaveRequests as [$nik, $type, $startOffset, $endOffset, $status, $verifiedBy, $verifiedAt, $note, $attachment]) {
            $request = LeaveRequest::updateOrCreate(
                [
                    'employee_id' => $employees[$nik]->id,
                    'type' => $type,
                    'start_date' => $today->copy()->addDays($startOffset)->toDateString(),
                ],
                [
                    'end_date' => $today->copy()->addDays($endOffset)->toDateString(),
                    'reason' => $note,
                    'attachment_path' => $attachment,
                    'status' => $status,
                    'verified_by' => $verifiedBy,
                    'verified_at' => $verifiedAt,
                    'verification_note' => $verifiedBy ? $note : null,
                ]
            );

            if ($status !== 'pending') {
                LeaveRequestStatusHistory::updateOrCreate(
                    ['leave_request_id' => $request->id, 'new_status' => $status],
                    [
                        'old_status' => 'pending',
                        'changed_by' => $verifiedBy,
                        'note' => $note,
                        'created_at' => $verifiedAt,
                    ]
                );
            }
        }

        $overtimes = [];
        $overtimeRequests = [
            ['SKN0001', -2, '18:00', '20:00', 2.00, 'approved', $hrdId, now()->subDay(), 'Perbaikan line produksi.'],
            ['SKN0002', 1, '18:00', '19:30', 1.50, 'pending', null, null, 'Persiapan audit produksi.'],
            ['SKN0003', -1, '18:00', '20:30', 2.50, 'rejected', $hrdId, now()->subDay(), 'Tidak sesuai jadwal lembur.'],
        ];

        foreach ($overtimeRequests as [$nik, $offset, $start, $end, $hours, $status, $verifiedBy, $verifiedAt, $reason]) {
            $overtimes[$status] = OvertimeRequest::updateOrCreate(
                [
                    'employee_id' => $employees[$nik]->id,
                    'overtime_date' => $today->copy()->addDays($offset)->toDateString(),
                ],
                [
                    'start_time' => $start,
                    'end_time' => $end,
                    'hours' => $hours,
                    'reason' => $reason,
                    'status' => $status,
                    'verified_by' => $verifiedBy,
                    'verified_at' => $verifiedAt,
                    'verification_note' => $verifiedBy ? $reason : null,
                ]
            );

            if ($status !== 'pending') {
                OvertimeRequestStatusHistory::updateOrCreate(
                    ['overtime_request_id' => $overtimes[$status]->id, 'new_status' => $status],
                    [
                        'old_status' => 'pending',
                        'changed_by' => $verifiedBy,
                        'note' => $reason,
                        'created_at' => $verifiedAt,
                    ]
                );
            }
        }

        return ['overtimes' => $overtimes];
    }

    private function seedPayroll(array $users, array $employees, array $jobClasses, array $requests): void
    {
        $period = now()->format('Y-m');
        $approvedOvertime = $requests['overtimes']['approved'];
        $payrollPeriod = PayrollPeriod::updateOrCreate(
            ['month' => (int) now()->month, 'year' => (int) now()->year],
            [
                'name' => 'Payroll '.now()->translatedFormat('F Y'),
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->endOfMonth()->toDateString(),
                'status' => 'processed',
                'created_by' => $users['keuangan']->id,
                'processed_at' => now(),
            ]
        );

        $deductions = [
            'BPJS-KES' => ['BPJS Kesehatan', 'bpjs_health', 'percentage', 1.00],
            'BPJS-TK' => ['BPJS Ketenagakerjaan', 'bpjs_employment', 'percentage', 2.00],
            'PPH21' => ['PPh 21', 'pph21', 'manual', null],
            'LATE' => ['Potongan Keterlambatan', 'late', 'manual', null],
            'LOAN' => ['Pinjaman Karyawan', 'loan', 'manual', null],
        ];

        foreach ($deductions as $code => [$name, $category, $calculationType, $percentage]) {
            DB::table('deduction_types')->updateOrInsert(
                ['code' => $code],
                [
                    'name' => $name,
                    'category' => $category,
                    'calculation_type' => $calculationType,
                    'percentage' => $percentage,
                    'is_active' => 'true',
                    'created_by' => $users['keuangan']->id,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        DB::table('overtime_rates')->updateOrInsert(
            ['name' => 'Rumus Lembur 1/173 Default'],
            [
                'job_class_id' => null,
                'calculation_type' => 'monthly_salary_divisor',
                'salary_divisor' => 173,
                'multiplier' => 1.50,
                'fixed_hourly_rate' => null,
                'effective_from' => now()->startOfMonth()->toDateString(),
                'effective_until' => null,
                'is_active' => 'true',
                'created_by' => $users['keuangan']->id,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        foreach (array_slice($employees, 0, 5) as $employee) {
            $employee->refresh();
            $baseSalary = $employee->jobClass->min_salary;
            $allowance = $employee->jobClass->default_allowance;
            $overtimePay = 0;
            $approvedHours = 0;

            if ($employee->id === $approvedOvertime->employee_id) {
                $approvedHours = (float) $approvedOvertime->hours;
                $overtimePay = (int) round(($baseSalary / 173) * 1.5 * $approvedHours);
            }

            $lateDeduction = (int) Attendance::where('employee_id', $employee->id)->sum('late_minutes') * 1000;
            $bpjsHealth = (int) round($baseSalary * 0.01);
            $bpjsEmployment = (int) round($baseSalary * 0.02);
            $pph21 = $baseSalary >= 8000000 ? 50000 : 0;
            $loan = $employee->nik === 'SKN0001' ? 100000 : 0;
            $totalDeductions = $bpjsHealth + $bpjsEmployment + $pph21 + $lateDeduction + $loan;
            $grossSalary = $baseSalary + $allowance + $overtimePay;

            $payroll = Payroll::updateOrCreate(
                ['employee_id' => $employee->id, 'period' => $period],
                [
                    'payroll_period_id' => $payrollPeriod->id,
                    'base_salary' => $baseSalary,
                    'fixed_allowance' => $allowance,
                    'approved_overtime_hours' => $approvedHours,
                    'overtime_pay' => $overtimePay,
                    'gross_salary' => $grossSalary,
                    'total_deductions' => $totalDeductions,
                    'take_home_pay' => $grossSalary - $totalDeductions,
                    'calculation_snapshot' => [
                        'gross_salary' => $grossSalary,
                        'formula' => 'take_home_pay = base_salary + allowance + overtime_pay - total_deductions',
                        'overtime_source' => $approvedHours > 0 ? 'approved overtime request only' : null,
                        'deductions' => compact('bpjsHealth', 'bpjsEmployment', 'pph21', 'lateDeduction', 'loan'),
                    ],
                    'status' => $employee->nik === 'SKN0001' ? 'final' : 'draft',
                    'generated_at' => now(),
                    'finalized_by' => $employee->nik === 'SKN0001' ? $users['keuangan']->id : null,
                    'finalized_at' => $employee->nik === 'SKN0001' ? now() : null,
                    'slip_path' => $employee->nik === 'SKN0001' ? "payroll-slips/{$period}/{$employee->nik}.pdf" : null,
                ]
            );

            if ($approvedHours > 0) {
                PayrollOvertime::updateOrCreate(
                    ['payroll_id' => $payroll->id, 'overtime_request_id' => $approvedOvertime->id],
                    [
                        'overtime_date' => $approvedOvertime->overtime_date,
                        'total_hours' => $approvedHours,
                        'rate_per_hour' => (int) round(($baseSalary / 173) * 1.5),
                        'amount' => $overtimePay,
                    ]
                );
            }

            $deductionRows = [
                ['BPJS-KES', 'bpjs_kesehatan', 'BPJS Kesehatan', $bpjsHealth, 'Potongan BPJS Kesehatan'],
                ['BPJS-TK', 'bpjs_ketenagakerjaan', 'BPJS Ketenagakerjaan', $bpjsEmployment, 'Potongan BPJS Ketenagakerjaan'],
                ['PPH21', 'pph21', 'PPh 21', $pph21, 'Potongan PPh 21'],
                ['LATE', 'late', 'Keterlambatan', $lateDeduction, 'Potongan dari menit terlambat absensi'],
                ['LOAN', 'loan', 'Pinjaman', $loan, 'Potongan pinjaman karyawan'],
            ];

            foreach ($deductionRows as [$code, $type, $name, $amount, $description]) {
                if ($amount <= 0) {
                    continue;
                }

                $deductionTypeId = DB::table('deduction_types')->where('code', $code)->value('id');
                PayrollDeduction::updateOrCreate(
                    ['payroll_id' => $payroll->id, 'type' => $type],
                    [
                        'deduction_type_id' => $deductionTypeId,
                        'name' => $name,
                        'amount' => $amount,
                        'description' => $description,
                        'source_type' => $type === 'late' ? Attendance::class : 'manual',
                        'source_id' => null,
                    ]
                );
            }

            PayrollStatusHistory::updateOrCreate(
                ['payroll_id' => $payroll->id, 'new_status' => $payroll->status],
                [
                    'old_status' => null,
                    'changed_by' => $users['keuangan']->id,
                    'note' => $payroll->status === 'final' ? 'Payroll demo difinalisasi.' : 'Payroll demo digenerate.',
                    'created_at' => now(),
                ]
            );
        }
    }

    private function seedAuditLogs(array $users, array $employees): void
    {
        $logs = [
            ['actor_id' => $users['pegawai']->id, 'action' => 'attendance.submitted', 'entity_type' => Attendance::class, 'entity_id' => Attendance::where('employee_id', $employees['SKN0001']->id)->latest('id')->value('id')],
            ['actor_id' => $users['hrd']->id, 'action' => 'request.approved', 'entity_type' => LeaveRequest::class, 'entity_id' => LeaveRequest::where('status', 'approved')->value('id')],
            ['actor_id' => $users['keuangan']->id, 'action' => 'payroll.generated', 'entity_type' => Payroll::class, 'entity_id' => Payroll::where('employee_id', $employees['SKN0001']->id)->value('id')],
        ];

        foreach ($logs as $log) {
            AuditLog::updateOrCreate(
                ['action' => $log['action'], 'entity_type' => $log['entity_type'], 'entity_id' => $log['entity_id']],
                [
                    'actor_id' => $log['actor_id'],
                    'before' => null,
                    'after' => ['demo' => 'true'],
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Demo Seeder',
                ]
            );
        }
    }

    private function dummyEmbedding(int $seed): array
    {
        return array_map(
            fn (int $index) => round(sin(($seed + 1) * ($index + 1)) / 10, 6),
            range(0, 15)
        );
    }
}
