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
                            <th class="py-4 px-6 font-semibold">Status</th>
                            <th class="py-4 px-6 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($employees as $employee)
                            <tr class="hover:bg-canvas transition-colors @if($employee->status === 'inactive') bg-red-50 @endif">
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
                                    @if ($employee->status === 'active')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-success/10 text-success">Aktif</span>
                                    @elseif ($employee->status === 'inactive')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-danger/10 text-danger">Nonaktif</span>
                                    @elseif ($employee->status === 'suspended')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-warning/10 text-warning">Suspend</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-surface border border-hairline text-muted">Unknown</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button type="button" 
                                            data-employee="{{ json_encode($employee) }}" 
                                            data-url="{{ route('hrd.employees.update', $employee) }}"
                                            data-delete-url="{{ route('hrd.employees.destroy', $employee) }}"
                                            onclick="openEditModal(this)"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-muted hover:bg-surface border border-transparent hover:border-hairline hover:shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center text-muted">Belum ada data pegawai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-muted bg-surface">
                <div class="flex items-center gap-3">
                    <span>Menampilkan <span class="font-bold text-ink">{{ $employees->firstItem() ?? 0 }}-{{ $employees->lastItem() ?? 0 }}</span> dari <span class="font-bold text-ink">{{ $employees->total() }}</span></span>
                    
                    <div class="flex items-center gap-2 border-l border-hairline pl-3">
                        <span>Tampilkan:</span>
                        <select onchange="updatePerPage(this.value)" class="bg-canvas border border-hairline rounded-lg px-2 py-1.5 text-xs font-bold text-ink focus:ring-2 focus:ring-brand-500 outline-none cursor-pointer hover:bg-surface transition-colors">
                            <option value="5" @selected(request('per_page') == 5)>5</option>
                            <option value="15" @selected(request('per_page', 15) == 15)>15</option>
                            <option value="50" @selected(request('per_page') == 50)>50</option>
                            <option value="100" @selected(request('per_page') == 100)>100</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-1">
                    @if ($employees->onFirstPage())
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-muted opacity-50 cursor-not-allowed">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </span>
                    @else
                        <a href="{{ $employees->previousPageUrl() }}&per_page={{ request('per_page', 15) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink hover:bg-canvas transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </a>
                    @endif

                    <span class="px-3 font-semibold text-ink">{{ $employees->currentPage() }} / {{ max(1, $employees->lastPage()) }}</span>

                    @if ($employees->hasMorePages())
                        <a href="{{ $employees->nextPageUrl() }}&per_page={{ request('per_page', 15) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink hover:bg-canvas transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    @else
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-muted opacity-50 cursor-not-allowed">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </span>
                    @endif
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
                
                <!-- Upload Box -->
                <div class="relative border-2 border-dashed border-hairline hover:border-brand-300 bg-canvas/30 rounded-2xl p-6 transition-colors group">
                    <div class="flex items-center gap-6">
                        <!-- Biometric Icon Placeholder -->
                        <div class="relative shrink-0 text-brand-500">
                            <div class="w-20 h-20 rounded-full bg-brand-50 border border-brand-100 flex items-center justify-center overflow-hidden">
                                <svg id="add-face-icon" xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3"/><path d="M12 17v.01"/></svg>
                                <img id="add-face-preview" src="" class="hidden w-full h-full object-cover">
                            </div>
                        </div>
                        
                        <!-- Status Info -->
                        <div>
                            <div class="flex items-center gap-2 text-ink font-bold text-sm mb-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-brand-500"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                Syarat Foto Biometrik AI
                            </div>
                            <p class="text-xs text-muted leading-relaxed max-w-sm">Pastikan wajah terlihat jelas, menghadap lurus ke depan, dengan pencahayaan terang. Hindari penggunaan kacamata gelap atau masker.</p>
                            
                            <div class="mt-4">
                                <label class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 text-brand-600 rounded-lg text-xs font-bold hover:bg-brand-100 transition-colors cursor-pointer focus-within:ring-2 focus-within:ring-brand-500/50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                                    <span>Upload Foto</span>
                                    <input type="file" name="face_photo" accept="image/*" class="hidden" onchange="previewAddFace(this)">
                                </label>
                                <div id="file-name-display" class="mt-2 text-[10px] text-muted font-medium truncate max-w-[200px]">Opsional. Belum ada file dipilih</div>
                            </div>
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
                        <input id="loginPasswordInput" type="text" name="password" placeholder="password" minlength="6" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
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

<!-- Edit Pegawai Modal -->
<div id="modal-edit-pegawai" class="fixed inset-0 z-[60] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" onclick="closeEditModal()"></div>
    
    <!-- Modal Content -->
    <div class="relative bg-surface rounded-2xl shadow-xl w-full max-w-lg mx-4 flex flex-col max-h-[90vh] overflow-hidden transform scale-95 transition-transform duration-300" id="modal-edit-content">
        <form id="form-edit-pegawai" method="POST" action="" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-hairline flex items-center justify-between bg-surface shrink-0">
                <h3 class="text-lg font-bold text-ink">Edit Data Pegawai</h3>
                <button type="button" onclick="closeEditModal()" class="text-muted hover:text-ink p-1 rounded-lg hover:bg-canvas transition-colors focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">NIK</label>
                        <input type="text" id="edit_nik" name="nik" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num" required>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Email Perusahaan</label>
                        <input type="email" id="edit_email" name="email" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Nama Lengkap</label>
                    <input type="text" id="edit_name" name="name" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Nomor Telepon</label>
                    <input type="text" id="edit_phone" name="phone" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Departemen</label>
                        <div class="relative">
                            <select id="edit_department_id" name="department_id" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                                @foreach ($masters['departments'] ?? [] as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Kelas Jabatan</label>
                        <div class="relative">
                            <select id="edit_job_class_id" name="job_class_id" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                                @foreach ($masters['job_classes'] ?? [] as $jobClass)
                                    <option value="{{ $jobClass->id }}">{{ $jobClass->name }}</option>
                                @endforeach
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Lokasi Kerja</label>
                        <div class="relative">
                            <select id="edit_work_location_id" name="work_location_id" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                                @foreach ($masters['work_locations'] ?? [] as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Status</label>
                        <div class="relative">
                            <select id="edit_status" name="status" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                                <option value="suspended">Suspend</option>
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5 pt-4 border-t border-hairline mt-4">
                    <label class="text-xs font-medium text-muted flex items-center justify-between mb-2">
                        <span>Wajah Referensi</span>
                        <span id="edit_face_status" class="text-[10px] font-bold px-1.5 py-0.5 rounded-md hidden"></span>
                    </label>
                    <input type="file" name="face_photo" accept="image/*" class="w-full text-xs text-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:uppercase file:bg-brand-50 file:text-brand-600 hover:file:bg-brand-100 cursor-pointer focus:outline-none">
                    <p class="text-[10px] text-muted mt-1.5 leading-relaxed">Opsional: Upload foto baru untuk mengubah/menambahkan referensi deteksi AI.</p>
                </div>
                
                <input type="hidden" id="edit_employment_type" name="employment_type">
            </div>
        </form>

        <!-- Footer -->
        <div class="p-4 border-t border-hairline bg-surface flex items-center justify-between shrink-0">
            <!-- Delete Form -->
            <form id="form-delete-pegawai" method="POST" action="" onsubmit="return confirm('Nonaktifkan pegawai ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-danger hover:bg-red-50 hover:text-red-700 transition-colors focus:outline-none flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                    Hapus Pegawai
                </button>
            </form>

            <div class="flex items-center gap-3">
                <button type="button" onclick="closeEditModal()" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-muted hover:text-ink hover:bg-canvas transition-colors focus:outline-none">
                    Batal
                </button>
                <button type="submit" form="form-edit-pegawai" class="px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // JS Logic for Action Dropdowns
    let activeDropdown = null;
    
    function toggleDropdown(id, event) {
        event.stopPropagation();
        const dropdown = document.getElementById(id);
        
        if (activeDropdown && activeDropdown !== dropdown) {
            activeDropdown.classList.add('hidden');
        }
        
        dropdown.classList.toggle('hidden');
        activeDropdown = dropdown.classList.contains('hidden') ? null : dropdown;
    }
    
    document.addEventListener('click', () => {
        if (activeDropdown) {
            activeDropdown.classList.add('hidden');
            activeDropdown = null;
        }
    });

    // JS Logic for Pagination elements per-page
    function updatePerPage(val) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', val);
        url.searchParams.delete('page'); // Reset to page 1 to prevent empty bounds
        window.location.href = url.toString();
    }

    // Preview Face Photo
    function previewAddFace(input) {
        const fileDisplay = document.getElementById('file-name-display');
        const previewImage = document.getElementById('add-face-preview');
        const previewIcon = document.getElementById('add-face-icon');
        
        if (input.files && input.files[0]) {
            fileDisplay.textContent = input.files[0].name;
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.classList.remove('hidden');
                previewIcon.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            fileDisplay.textContent = 'Opsional. Belum ada file dipilih';
            previewImage.src = '';
            previewImage.classList.add('hidden');
            previewIcon.classList.remove('hidden');
        }
    }

    // JS Logic for Edit Pegawai Modal
    function openEditModal(buttonEl) {
        // Close active dropdown if any
        if (activeDropdown) {
            activeDropdown.classList.add('hidden');
            activeDropdown = null;
        }

        const employee = JSON.parse(buttonEl.getAttribute('data-employee'));
        const formUrl = buttonEl.getAttribute('data-url');
        const deleteUrl = buttonEl.getAttribute('data-delete-url');
        
        // Populate form fields
        document.getElementById('form-edit-pegawai').action = formUrl;
        document.getElementById('form-delete-pegawai').action = deleteUrl;
        document.getElementById('edit_nik').value = employee.nik || '';
        document.getElementById('edit_name').value = employee.name || '';
        document.getElementById('edit_email').value = employee.email || '';
        document.getElementById('edit_phone').value = employee.phone || '';
        document.getElementById('edit_department_id').value = employee.department_id || '';
        document.getElementById('edit_job_class_id').value = employee.job_class_id || '';
        document.getElementById('edit_work_location_id').value = employee.work_location_id || '';
        document.getElementById('edit_status').value = employee.status || 'active';
        document.getElementById('edit_employment_type').value = employee.employment_type || 'office';
        
        // Show Face Status Badge
        const faceStatusEl = document.getElementById('edit_face_status');
        if (employee.face_registered_at) {
            faceStatusEl.className = 'inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-success/10 text-success';
            faceStatusEl.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Terdaftar`;
        } else {
            faceStatusEl.className = 'inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-warning/10 text-warning';
            faceStatusEl.innerHTML = `Belum Ada`;
        }
        
        // Show Modal with animation
        const modal = document.getElementById('modal-edit-pegawai');
        const content = document.getElementById('modal-edit-content');
        
        modal.classList.remove('hidden');
        // trigger reflow
        void modal.offsetWidth; 
        modal.classList.remove('opacity-0');
        content.classList.remove('scale-95');
    }

    function closeEditModal() {
        const modal = document.getElementById('modal-edit-pegawai');
        const content = document.getElementById('modal-edit-content');
        
        modal.classList.add('opacity-0');
        content.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300); // match transition duration
    }

    function toggleLoginFields() {
        const checkbox = document.getElementById('createUserCheckbox');
        const fields = document.getElementById('loginFields');
        email.disabled = !checkbox.checked;
        password.disabled = !checkbox.checked;
    }

    toggleLoginFields();
</script>
@endsection


