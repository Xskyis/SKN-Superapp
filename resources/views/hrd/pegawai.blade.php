@extends('layouts.app')

@section('title', 'Pegawai - SKN Superapp')

@section('content')
<div class="flex h-full gap-6">
    <!-- Main Content Area (List Pegawai) -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-ink mb-1">Pegawai</h1>
            <p class="text-muted">Kelola data master & wajah referensi karyawan.</p>
        </div>

        <!-- Filter & Search -->
        <div class="flex items-center gap-4 mb-6">
            <div class="relative flex-1 max-w-md">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIK..." class="w-full bg-surface border border-hairline rounded-xl py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink placeholder-muted">
            </div>
            <div class="relative">
                <select name="department_id" onchange="location.href='{{ route('hrd.employees.index') }}?department_id=' + this.value" class="appearance-none bg-surface border border-hairline rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink cursor-pointer">
                    <option value="">Departemen</option>
                    @foreach ($masters['departments'] ?? [] as $department)
                        <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
            </div>
            
            <!-- Button Tambah Pegawai is actually opening the drawer -->
            <button class="ml-auto flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-brand-700 transition-colors shadow-sm" onclick="document.getElementById('drawer-tambah-pegawai').classList.remove('translate-x-full')">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Pegawai
            </button>
        </div>

        <!-- Employee List Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-canvas sticky top-0 z-10">
                        <tr class="text-xs font-semibold text-muted border-b border-hairline uppercase tracking-wider">
                            <th class="py-4 px-6 font-semibold">Pegawai</th>
                            <th class="py-4 px-6 font-semibold">Departemen</th>
                            <th class="py-4 px-6 font-semibold">Kelas Jabatan</th>
                            <th class="py-4 px-6 font-semibold">Lokasi Kerja</th>
                            <th class="py-4 px-6 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($employees as $employee)
                            <tr class="hover:bg-canvas transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-4">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=random" alt="{{ $employee->name }}" class="w-12 h-12 rounded-full border border-hairline">
                                        <div>
                                            <div class="font-bold text-ink text-base">{{ $employee->name }}</div>
                                            <div class="text-xs text-muted flex items-center gap-2 mt-1">
                                                <span class="font-medium">NIK:</span>
                                                <span class="num text-ink">{{ $employee->nik }}</span>
                                            </div>
                                            <div class="text-xs mt-1">
                                                @if ($employee->user)
                                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 font-semibold text-success">Akun: {{ $employee->user->email }}</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-yellow-50 px-2 py-0.5 font-semibold text-warning">Belum ada akun login</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-ink font-medium">{{ $employee->department?->name ?? '-' }}</td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold bg-indigo-50 text-indigo-700">{{ $employee->jobClass?->name ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-6 text-muted font-medium">
                                    <div class="flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                        {{ $employee->workLocation?->name ?? '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-col items-end gap-2">
                                        <form method="POST" action="{{ route('hrd.employees.update', $employee) }}" class="flex items-center justify-end gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="department_id" value="{{ $employee->department_id }}">
                                            <input type="hidden" name="job_class_id" value="{{ $employee->job_class_id }}">
                                            <input type="hidden" name="work_location_id" value="{{ $employee->work_location_id }}">
                                            <input type="hidden" name="nik" value="{{ $employee->nik }}">
                                            <input type="hidden" name="name" value="{{ $employee->name }}">
                                            <input type="hidden" name="email" value="{{ $employee->email }}">
                                            <input type="hidden" name="phone" value="{{ $employee->phone }}">
                                            <input type="hidden" name="employment_type" value="{{ $employee->employment_type }}">
                                            <select name="status" class="bg-canvas border border-hairline rounded-lg px-2 py-1 text-xs font-semibold text-ink">
                                                <option value="active" @selected($employee->status === 'active')>Aktif</option>
                                                <option value="inactive" @selected($employee->status === 'inactive')>Nonaktif</option>
                                                <option value="suspended" @selected($employee->status === 'suspended')>Suspend</option>
                                            </select>
                                            <button class="px-3 py-1.5 bg-brand-50 text-brand-600 text-xs font-bold rounded-lg hover:bg-brand-100">Update</button>
                                        </form>
                                        <form method="POST" action="{{ route('hrd.employees.face-reference', $employee) }}" enctype="multipart/form-data" class="flex items-center justify-end gap-2">
                                            @csrf
                                            <input type="file" name="photo" accept="image/*" class="w-36 text-xs text-muted">
                                            <button class="px-3 py-1.5 bg-green-50 text-success text-xs font-bold rounded-lg hover:bg-green-100">Upload Wajah</button>
                                        </form>
                                        <form method="POST" action="{{ route('hrd.employees.destroy', $employee) }}" onsubmit="return confirm('Nonaktifkan pegawai ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1.5 bg-red-50 text-danger text-xs font-bold rounded-lg hover:bg-red-100">Nonaktifkan</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 px-6 text-center text-muted">Belum ada data pegawai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex items-center justify-between text-sm text-muted bg-surface">
                <span>Menampilkan {{ $employees->firstItem() ?? 0 }}-{{ $employees->lastItem() ?? 0 }} dari {{ $employees->total() }}</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <span class="px-2">{{ $employees->currentPage() }} / {{ $employees->lastPage() }}</span>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Drawer: Tambah Pegawai (Using translate-x for animation, starting visible for mockup or toggled via JS) -->
    <!-- Note: in real implementation, this would be fixed to right side or a proper slide-over. For this mockup, we'll make it a fixed overlay. -->
    
    <!-- Drawer Overlay & Panel -->
    <form id="drawer-tambah-pegawai" method="POST" action="{{ route('hrd.employees.store') }}" enctype="multipart/form-data" class="fixed inset-y-0 right-0 z-50 w-full sm:w-[480px] bg-surface shadow-[-8px_0_32px_rgba(30,42,50,0.08)] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col border-l border-hairline">
        @csrf
        
        <!-- Drawer Header -->
        <div class="px-8 py-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink">Tambah Pegawai</h2>
                <p class="text-sm text-muted mt-1">Lengkapi data master karyawan baru</p>
            </div>
            <button type="button" class="text-muted hover:text-ink p-2 -mr-2 transition-colors rounded-lg hover:bg-canvas" onclick="document.getElementById('drawer-tambah-pegawai').classList.add('translate-x-full')">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Drawer Content -->
        <div class="flex-1 overflow-y-auto p-8 space-y-8 bg-surface">
            
            <!-- Section: Foto Wajah -->
            <section>
                <h3 class="text-sm font-semibold text-ink mb-4">Foto Referensi Wajah</h3>
                
                <!-- Upload/Camera Box (Success State per mockup) -->
                <div class="relative border-2 border-dashed border-success/40 bg-green-50/30 rounded-2xl p-6 transition-colors">
                    <div class="flex items-center gap-6">
                        <!-- Avatar Preview -->
                        <div class="relative shrink-0">
                            <div class="w-20 h-20 rounded-full bg-surface border-4 border-success overflow-hidden p-0.5">
                                <img src="https://ui-avatars.com/api/?name=Wajah+Karyawan&background=random" alt="Wajah" class="w-full h-full rounded-full object-cover">
                            </div>
                        </div>
                        
                        <!-- Status Info -->
                        <div>
                            <div class="flex items-center gap-2 text-success font-semibold text-sm mb-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                                Wajah terdeteksi
                            </div>
                            <p class="text-xs text-muted mb-2 font-medium">Opsional: upload foto untuk enroll AI dan simpan embedding.</p>
                            <p class="text-xs text-muted leading-relaxed">Data wajah akan digunakan sebagai referensi presensi biometrik.</p>
                            <input type="file" name="face_photo" accept="image/*" class="mt-3 text-xs text-muted">
                        </div>
                    </div>
                </div>
            </section>

            <hr class="border-hairline">

            <!-- Section: Identitas -->
            <section class="space-y-4">
                <h3 class="text-sm font-semibold text-ink mb-2">Identitas</h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">NIK</label>
                        <input type="text" name="nik" placeholder="Contoh: SKN0001" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Email Perusahaan</label>
                        <input type="email" name="email" placeholder="contoh@skn.com" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Masukkan nama sesuai KTP" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Departemen</label>
                    <div class="relative">
                        <select name="department_id" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            @foreach ($masters['departments'] ?? [] as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>
            </section>

            <hr class="border-hairline">

            <!-- Section: Akun Login -->
            <section class="space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-ink mb-1">Akun Login Pegawai</h3>
                    <p class="text-xs text-muted leading-relaxed">HRD menyiapkan email dan password awal agar pegawai bisa login untuk absensi, pengajuan, dan melihat status.</p>
                </div>

                <label class="flex items-start gap-3 rounded-xl border border-hairline bg-canvas/60 p-3 cursor-pointer">
                    <input id="createUserCheckbox" type="checkbox" name="create_user" value="1" checked class="mt-1 h-4 w-4 rounded border-hairline text-brand-600 focus:ring-brand-500" onchange="toggleLoginFields()">
                    <span>
                        <span class="block text-sm font-semibold text-ink">Buat akun login sekarang</span>
                        <span class="block text-xs text-muted mt-0.5">Role otomatis: Pegawai.</span>
                    </span>
                </label>

                <div id="loginFields" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Email Login</label>
                        <input id="loginEmailInput" type="email" name="login_email" placeholder="pegawai@skn.com" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Password Awal</label>
                        <input id="loginPasswordInput" type="text" name="password" value="password" minlength="6" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                    </div>
                </div>
            </section>

            <hr class="border-hairline">

            <!-- Section: Jabatan & Lokasi -->
            <section class="space-y-4 pb-8">
                <h3 class="text-sm font-semibold text-ink mb-2">Jabatan & Lokasi</h3>
                
                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Kelas Jabatan</label>
                    <div class="relative">
                        <select name="job_class_id" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            @foreach ($masters['job_classes'] ?? [] as $jobClass)
                                <option value="{{ $jobClass->id }}">{{ $jobClass->name }}</option>
                            @endforeach
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>

                <!-- Info Box Kelas Jabatan -->
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 flex items-center gap-3">
                    <div class="text-info shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                    </div>
                    <div class="text-sm text-info font-medium">
                        HRD menetapkan kelas jabatan pegawai. Nominal gaji payroll final tetap dikelola oleh Keuangan.
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Lokasi Kerja Utama</label>
                    <select name="work_location_id" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                        @foreach ($masters['work_locations'] ?? [] as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="employment_type" value="office">
                <input type="hidden" name="status" value="active">
            </section>

        </div>

        <!-- Drawer Footer (Sticky Actions) -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button type="button" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-muted hover:text-ink hover:bg-canvas transition-colors" onclick="document.getElementById('drawer-tambah-pegawai').classList.add('translate-x-full')">
                Batal
            </button>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors">
                Simpan Pegawai
            </button>
        </div>
    </form>
</div>
<script>
    function toggleLoginFields() {
        const checkbox = document.getElementById('createUserCheckbox');
        const fields = document.getElementById('loginFields');
        const email = document.getElementById('loginEmailInput');
        const password = document.getElementById('loginPasswordInput');

        if (!checkbox || !fields || !email || !password) {
            return;
        }

        fields.classList.toggle('opacity-50', !checkbox.checked);
        email.required = checkbox.checked;
        password.required = checkbox.checked;
        email.disabled = !checkbox.checked;
        password.disabled = !checkbox.checked;
    }

    toggleLoginFields();
</script>
@endsection


