@extends('layouts.app')

@section('title', 'Departemen - SKN Superapp')

@section('content')
<div class="flex flex-col xl:flex-row h-full gap-4 md:gap-6">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Departemen</h1>
                <p class="text-muted">Struktur departemen perusahaan untuk klasifikasi pegawai.</p>
            </div>
            <div>
                <button type="button" onclick="const p = document.getElementById('panelTambahDepartemen'); p.classList.toggle('hidden'); p.classList.toggle('flex');" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Departemen
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="18" x="3" y="3" rx="1"/><rect width="8" height="12" x="13" y="9" rx="1"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Total Departemen</div>
                    <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['total'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Pegawai Terdaftar</div>
                    <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['assigned_employees'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Aktif</div>
                    <div class="text-2xl lg:text-xl xl:text-2xl font-bold text-ink num truncate">{{ number_format($stats['active_departments'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="relative w-full sm:w-[320px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari departemen..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
            </div>
        </div>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-6">Nama Departemen</th>
                            <th class="py-4 px-6">Kode</th>
                            <th class="py-4 px-6">Deskripsi</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6">Jumlah Pegawai</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($departments as $department)
                            <tr class="hover:bg-canvas transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-ink text-base">{{ $department->name }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2 py-1 bg-brand-50 text-brand-600 rounded-lg text-xs font-bold">{{ $department->code }}</span>
                                </td>
                                <td class="py-4 px-6 text-muted max-w-xs truncate">
                                    {{ $department->description ?: '-' }}
                                </td>
                                <td class="py-4 px-6">
                                    @if($department->is_active === 'true' || $department->is_active === true)
                                        <span class="px-2 py-1 bg-green-50 text-green-600 border border-green-100 rounded-lg text-xs font-bold">Aktif</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-50 text-red-600 border border-red-100 rounded-lg text-xs font-bold">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-1.5 text-muted">
                                        <span class="font-semibold text-ink num">{{ number_format($department->employees_count, 0, ',', '.') }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button type="button" 
                                            data-department="{{ json_encode($department) }}" 
                                            data-url="{{ route('hrd.departments.update', $department) }}"
                                            data-delete-url="{{ route('hrd.departments.destroy', $department) }}"
                                            onclick="openEditModal(this)"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-muted hover:bg-canvas border border-transparent hover:border-hairline hover:shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center text-muted">Belum ada departemen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-3 sm:gap-0">
                <span>Menampilkan {{ $departments->count() }} dari {{ $departments->count() }} entri</span>
            </div>
        </div>
    </div>

    <!-- Edit Departemen Modal -->
    <div id="modal-edit-department" class="fixed inset-0 z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm" onclick="closeEditModal()"></div>
        
        <!-- Modal Content -->
        <div class="relative bg-surface rounded-2xl shadow-xl w-full max-w-lg mx-4 flex flex-col max-h-[90vh] overflow-hidden transform scale-95 transition-transform duration-300" id="modal-edit-content">
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-hairline flex items-center justify-between bg-surface shrink-0">
                <h3 class="text-lg font-bold text-ink">Edit Departemen</h3>
                <button type="button" onclick="closeEditModal()" class="text-muted hover:text-ink p-1 rounded-lg hover:bg-canvas transition-colors focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <form id="form-edit-department" method="POST" action="" class="flex-1 overflow-y-auto">
                @csrf
                @method('PATCH')
                
                <!-- Body -->
                <div class="p-6 space-y-6">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nama Departemen</label>
                                <input type="text" id="edit_name" name="name" required class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Kode Departemen</label>
                                <input type="text" id="edit_code" name="code" required class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink uppercase">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Deskripsi</label>
                            <textarea id="edit_description" name="description" rows="3" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink resize-none"></textarea>
                        </div>
                        
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Status Aktif</label>
                            <div class="relative">
                                <select id="edit_is_active" name="is_active" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Footer -->
            <div class="p-4 border-t border-hairline bg-surface flex items-center justify-between shrink-0">
                <!-- Delete Form -->
                <form id="form-delete-department" method="POST" action="" onsubmit="return confirm('Nonaktifkan departemen ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-danger hover:bg-red-50 hover:text-red-700 transition-colors focus:outline-none flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                        Nonaktifkan
                    </button>
                </form>

                <div class="flex items-center gap-3">
                    <button type="button" onclick="closeEditModal()" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-muted hover:text-ink hover:bg-canvas transition-colors focus:outline-none">
                        Batal
                    </button>
                    <button type="submit" form="form-edit-department" class="px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Drawer Panel (Tambah Departemen) -->
    <form id="panelTambahDepartemen" method="POST" action="{{ route('hrd.departments.store') }}" class="hidden w-full xl:w-[420px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex-col h-auto xl:h-full overflow-hidden">
        @csrf
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink mb-1">Tambah Departemen</h2>
                <p class="text-[13px] text-muted leading-relaxed">Buat departemen baru untuk struktur organisasi perusahaan.</p>
            </div>
            <button type="button" onclick="const p = document.getElementById('panelTambahDepartemen'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1 -mr-2 transition-colors rounded-lg hover:bg-canvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-8 bg-surface">
            
            <!-- Section 1: Identitas Departemen -->
            <section class="space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-accent-500"><rect width="8" height="18" x="3" y="3" rx="1"/><rect width="8" height="12" x="13" y="9" rx="1"/></svg>
                    <h3 class="text-sm font-bold text-accent-500">Informasi Departemen</h3>
                </div>
                
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nama Departemen</label>
                    <input type="text" name="name" required placeholder="Contoh: Produksi" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Kode Departemen</label>
                    <input type="text" name="code" required placeholder="Contoh: PRD" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted uppercase">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Deskripsi</label>
                    <textarea name="description" placeholder="Jelaskan fungsional departemen ini..." rows="3" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none"></textarea>
                </div>
                
                <input type="hidden" name="is_active" value="1">
            </section>

        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button type="button" onclick="const p = document.getElementById('panelTambahDepartemen'); p.classList.add('hidden'); p.classList.remove('flex');" class="px-6 py-2.5 rounded-xl text-sm font-bold text-ink bg-surface border border-hairline hover:bg-canvas transition-colors w-full sm:w-auto">
                Batal
            </button>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors w-full sm:w-auto">
                Simpan
            </button>
        </div>
    </form>
</div>

<script>
    function openEditModal(buttonEl) {
        const department = JSON.parse(buttonEl.getAttribute('data-department'));
        
        document.getElementById('form-edit-department').action = buttonEl.getAttribute('data-url');
        document.getElementById('form-delete-department').action = buttonEl.getAttribute('data-delete-url');
        
        document.getElementById('edit_name').value = department.name || '';
        document.getElementById('edit_code').value = department.code || '';
        document.getElementById('edit_description').value = department.description || '';
        document.getElementById('edit_is_active').value = (department.is_active === 'true' || department.is_active === true) ? '1' : '0';

        const modal = document.getElementById('modal-edit-department');
        const content = document.getElementById('modal-edit-content');
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // Trigger reflow
        void modal.offsetWidth;
        
        modal.classList.remove('opacity-0');
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }

    function closeEditModal() {
        const modal = document.getElementById('modal-edit-department');
        const content = document.getElementById('modal-edit-content');
        
        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
</script>
@endsection
