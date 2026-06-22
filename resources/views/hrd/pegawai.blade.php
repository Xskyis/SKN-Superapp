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
                <input type="text" placeholder="Cari nama atau NIK..." class="w-full bg-surface border border-hairline rounded-xl py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink placeholder-muted">
            </div>
            <div class="relative">
                <select class="appearance-none bg-surface border border-hairline rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink cursor-pointer">
                    <option value="">Departemen</option>
                    <option value="Teknologi Informasi">Teknologi Informasi</option>
                    <option value="Operasional">Operasional</option>
                    <option value="HR & GA">HR & GA</option>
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
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        <!-- Row 1 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-4">
                                    <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=random" alt="Budi" class="w-12 h-12 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-base">Budi Santoso</div>
                                        <div class="text-xs text-muted flex items-center gap-2 mt-1">
                                            <span class="font-medium">NIK:</span>
                                            <span class="num text-ink">19980712-009</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-ink font-medium">Teknologi</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold bg-indigo-50 text-indigo-700">Senior Engineer</span>
                            </td>
                            <td class="py-4 px-6 text-muted font-medium">
                                <div class="flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    HO - Jakarta
                                </div>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-4">
                                    <img src="https://ui-avatars.com/api/?name=Siti+Aminah&background=random" alt="Siti" class="w-12 h-12 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-base">Siti Aminah</div>
                                        <div class="text-xs text-muted flex items-center gap-2 mt-1">
                                            <span class="font-medium">NIK:</span>
                                            <span class="num text-ink">19950523-014</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-ink font-medium">Operasional</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold bg-blue-50 text-blue-700">Junior Staff</span>
                            </td>
                            <td class="py-4 px-6 text-muted font-medium">
                                <div class="flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    Pabrik Cikarang
                                </div>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-4">
                                    <img src="https://ui-avatars.com/api/?name=Aditya+Pratama&background=random" alt="Aditya" class="w-12 h-12 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-base">Aditya Pratama</div>
                                        <div class="text-xs text-muted flex items-center gap-2 mt-1">
                                            <span class="font-medium">NIK:</span>
                                            <span class="num text-ink">19901210-002</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-ink font-medium">Teknologi</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold bg-indigo-50 text-indigo-700">Lead Developer</span>
                            </td>
                            <td class="py-4 px-6 text-muted font-medium">
                                <div class="flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    HO - Jakarta
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex items-center justify-between text-sm text-muted bg-surface">
                <span>Menampilkan 1-10 dari 150</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-50 text-brand-600 font-semibold">1</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">2</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">3</button>
                    <span class="px-1">...</span>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">15</button>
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
    <div id="drawer-tambah-pegawai" class="fixed inset-y-0 right-0 z-50 w-[480px] bg-surface shadow-[-8px_0_32px_rgba(30,42,50,0.08)] transform translate-x-0 transition-transform duration-300 ease-in-out flex flex-col border-l border-hairline">
        
        <!-- Drawer Header -->
        <div class="px-8 py-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink">Tambah Pegawai</h2>
                <p class="text-sm text-muted mt-1">Lengkapi data master karyawan baru</p>
            </div>
            <button class="text-muted hover:text-ink p-2 -mr-2 transition-colors rounded-lg hover:bg-canvas" onclick="document.getElementById('drawer-tambah-pegawai').classList.add('translate-x-full')">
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
                            <p class="text-xs text-muted mb-2 font-medium">det_score 0.93 • Embedding tersimpan</p>
                            <p class="text-xs text-muted leading-relaxed">Data wajah akan digunakan sebagai referensi presensi biometrik.</p>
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
                        <input type="text" value="19980712-009" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-muted">Email Perusahaan</label>
                        <input type="email" placeholder="contoh@skn.com" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Nama Lengkap</label>
                    <input type="text" placeholder="Masukkan nama sesuai KTP" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Departemen</label>
                    <div class="relative">
                        <select class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            <option>Teknologi Informasi</option>
                            <option>Operasional</option>
                            <option>HR & GA</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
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
                        <select class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            <option>Senior Staff (Grade 4)</option>
                            <option>Junior Staff (Grade 3)</option>
                            <option>Manager (Grade 6)</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>

                <!-- Info Box Gaji Pokok -->
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 flex items-center gap-3">
                    <div class="text-info shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                    </div>
                    <div class="text-sm text-info font-medium">
                        Rentang gaji pokok: <span class="font-bold num">Rp4.500.000 - Rp6.000.000</span>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-medium text-muted">Lokasi Kerja Utama</label>
                    <input type="text" placeholder="Contoh: HO - Jakarta atau Pabrik Cikarang" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                </div>
            </section>

        </div>

        <!-- Drawer Footer (Sticky Actions) -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button class="px-6 py-2.5 rounded-xl text-sm font-semibold text-muted hover:text-ink hover:bg-canvas transition-colors" onclick="document.getElementById('drawer-tambah-pegawai').classList.add('translate-x-full')">
                Batal
            </button>
            <button class="px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors">
                Simpan Pegawai
            </button>
        </div>
    </div>
</div>
@endsection
