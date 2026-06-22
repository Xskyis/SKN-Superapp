<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeFaceReferenceController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FinanceDashboardController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\HrdAttendanceCorrectionController;
use App\Http\Controllers\HrdDashboardController;
use App\Http\Controllers\HrdPageController;
use App\Http\Controllers\HrdVerificationController;
use App\Http\Controllers\JobClassController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OvertimeRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollSetupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkLocationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return view('welcome');
    }

    return match (true) {
        auth()->user()->hasRole('hrd') => redirect('/hrd/dashboard'),
        auth()->user()->hasRole('keuangan') => redirect('/finance/dashboard'),
        default => redirect('/pegawai/attendance'),
    };
});

Route::get('/health', HealthCheckController::class)->name('health');
Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:hrd'])->prefix('hrd')->name('hrd.')->group(function () {
    Route::get('/dashboard/export.csv', [HrdDashboardController::class, 'exportCsv'])->name('dashboard.export');
    Route::get('/dashboard', [HrdDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pegawai', [EmployeeController::class, 'index'])->name('employees.index');
    Route::post('/pegawai', [EmployeeController::class, 'store'])->name('employees.store');
    Route::patch('/pegawai/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/pegawai/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::post('/pegawai/{employee}/face-reference', [EmployeeFaceReferenceController::class, 'store'])->name('employees.face-reference');
    Route::get('/absensi', [HrdPageController::class, 'attendances'])->name('attendances.page');
    Route::get('/absensi/export.csv', [HrdPageController::class, 'exportAttendancesCsv'])->name('attendances.export');
    Route::patch('/absensi/{attendance}/correct', [HrdAttendanceCorrectionController::class, 'update'])->name('attendances.correct');
    Route::get('/kelas-jabatan', [HrdPageController::class, 'jobClasses'])->name('job-classes.page');
    Route::post('/kelas-jabatan', [JobClassController::class, 'store'])->name('job-classes.store');
    Route::patch('/kelas-jabatan/{jobClass}', [JobClassController::class, 'update'])->name('job-classes.update');
    Route::delete('/kelas-jabatan/{jobClass}', [JobClassController::class, 'destroy'])->name('job-classes.destroy');
    Route::get('/verifikasi-pengajuan', [HrdPageController::class, 'verifications'])->name('verifications.page');
    Route::post('/verifikasi-pengajuan/cuti/{leaveRequest}/approve', [HrdVerificationController::class, 'approveLeave'])->name('leave.approve');
    Route::post('/verifikasi-pengajuan/cuti/{leaveRequest}/reject', [HrdVerificationController::class, 'rejectLeave'])->name('leave.reject');
    Route::post('/verifikasi-pengajuan/lembur/{overtimeRequest}/approve', [HrdVerificationController::class, 'approveOvertime'])->name('overtime.approve');
    Route::post('/verifikasi-pengajuan/lembur/{overtimeRequest}/reject', [HrdVerificationController::class, 'rejectOvertime'])->name('overtime.reject');
    Route::get('/penugasan', [HrdPageController::class, 'assignments'])->name('assignments.page');
    Route::post('/penugasan', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::patch('/penugasan/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/penugasan/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/pengumuman', [HrdPageController::class, 'announcements'])->name('announcements.page');
    Route::post('/pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::patch('/pengumuman/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::get('/pengaturan', [HrdPageController::class, 'settings'])->name('settings.page');
});

Route::middleware(['auth', 'role:keuangan'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('/dashboard', [FinanceDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:pegawai'])->prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/attendance', fn () => response()->json(['message' => 'Endpoint pegawai aktif.']))->name('attendance');
});

Route::middleware('auth')->prefix('api')->name('api.')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('me');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::middleware('role:hrd')->prefix('hrd')->name('hrd.')->group(function () {
        Route::get('/dashboard', [HrdDashboardController::class, 'index'])->name('dashboard');
        Route::apiResource('employees', EmployeeController::class);
        Route::post('/employees/{employee}/face-reference', [EmployeeFaceReferenceController::class, 'store'])->name('employees.face-reference');
        Route::apiResource('departments', DepartmentController::class)->except(['show']);
        Route::apiResource('job-classes', JobClassController::class)->except(['show']);
        Route::apiResource('work-locations', WorkLocationController::class)->except(['show']);
        Route::apiResource('assignments', AssignmentController::class)->except(['show']);
        Route::apiResource('announcements', AnnouncementController::class)->except(['show']);
        Route::get('/leave-requests', [LeaveRequestController::class, 'index'])->name('leave.index');
        Route::get('/overtime-requests', [OvertimeRequestController::class, 'index'])->name('overtime.index');
        Route::patch('/attendances/{attendance}/correct', [HrdAttendanceCorrectionController::class, 'update'])->name('attendances.correct');
        Route::post('/leave-requests/{leaveRequest}/approve', [HrdVerificationController::class, 'approveLeave'])->name('leave.approve');
        Route::post('/leave-requests/{leaveRequest}/reject', [HrdVerificationController::class, 'rejectLeave'])->name('leave.reject');
        Route::post('/overtime-requests/{overtimeRequest}/approve', [HrdVerificationController::class, 'approveOvertime'])->name('overtime.approve');
        Route::post('/overtime-requests/{overtimeRequest}/reject', [HrdVerificationController::class, 'rejectOvertime'])->name('overtime.reject');
    });

    Route::middleware('role:pegawai')->group(function () {
        Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
        Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
        Route::get('/leave-requests', [LeaveRequestController::class, 'index'])->name('leave.index');
        Route::post('/leave-requests', [LeaveRequestController::class, 'store'])->name('leave.store');
        Route::get('/overtime-requests', [OvertimeRequestController::class, 'index'])->name('overtime.index');
        Route::post('/overtime-requests', [OvertimeRequestController::class, 'store'])->name('overtime.store');
    });

    Route::middleware('role:keuangan')->prefix('finance')->name('finance.')->group(function () {
        Route::get('/dashboard', [FinanceDashboardController::class, 'index'])->name('dashboard');
        Route::get('/payroll-periods', [PayrollController::class, 'periods'])->name('payroll-periods');
        Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
        Route::get('/payrolls/{payroll}', [PayrollController::class, 'show'])->name('payrolls.show');
        Route::post('/payrolls/generate', [PayrollController::class, 'generate'])->name('payrolls.generate');
        Route::post('/payrolls/{payroll}/finalize', [PayrollController::class, 'finalize'])->name('payrolls.finalize');
        Route::get('/salary-components', [PayrollSetupController::class, 'salaryComponents'])->name('salary-components.index');
        Route::post('/salary-components', [PayrollSetupController::class, 'storeSalaryComponent'])->name('salary-components.store');
        Route::get('/overtime-rates', [PayrollSetupController::class, 'overtimeRates'])->name('overtime-rates.index');
        Route::post('/overtime-rates', [PayrollSetupController::class, 'storeOvertimeRate'])->name('overtime-rates.store');
        Route::get('/deduction-types', [PayrollSetupController::class, 'deductionTypes'])->name('deduction-types.index');
        Route::post('/deduction-types', [PayrollSetupController::class, 'storeDeductionType'])->name('deduction-types.store');
        Route::get('/employee-deductions', [PayrollSetupController::class, 'employeeDeductions'])->name('employee-deductions.index');
        Route::post('/employee-deductions', [PayrollSetupController::class, 'storeEmployeeDeduction'])->name('employee-deductions.store');
        Route::get('/exports/payroll.csv', [ExportController::class, 'payrollCsv'])->name('exports.payroll');
    });

    Route::middleware('role:hrd|keuangan')->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::patch('/{user}/status', [UserController::class, 'updateStatus'])->name('status');
    });
});

Route::get('/hrd/absensi', function () {
    return view('hrd.absensi'); 
});

Route::get('/hrd/kelas-jabatan', function () {
    return view('hrd.kelas_jabatan'); 
});

Route::get('/hrd/verifikasi-pengajuan', function () {
    return view('hrd.verifikasi_pengajuan'); 
});

Route::get('/hrd/penugasan', function () {
    return view('hrd.penugasan'); 
});

Route::get('/hrd/pengumuman', function () {
    return view('hrd.pengumuman'); 
});

Route::get('/hrd/pengaturan', function () {
    return view('hrd.pengaturan'); 
});

// Employee Routes
Route::get('/employee/dashboard', function () {
    return view('employee.dashboard'); 
});

// Finance Routes
Route::get('/finance/dashboard', function () {
    return view('finance.dashboard'); 
});

Route::get('/finance/komponen-gaji', function () {
    return view('finance.komponen_gaji'); 
});

Route::get('/finance/tarif-potongan', function () {
    return view('finance.tarif_potongan'); 
});

Route::get('/finance/payroll', function () {
    return view('finance.payroll'); 
});

Route::get('/finance/rekap-kehadiran', function () {
    return view('finance.rekap_kehadiran'); 
});
