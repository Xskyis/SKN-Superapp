@extends('layouts.app')

@section('title', 'Pengumuman - SKN Superapp')

@section('content')
<div class="flex flex-col h-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-ink mb-1">Pengumuman</h1>
            <p class="text-muted">Sampaikan informasi ke pegawai.</p>
        </div>
        <div>
            <button type="button" onclick="const p = document.getElementById('panelBuatPengumuman'); p.classList.remove('hidden'); p.classList.add('flex');" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Buat Pengumuman
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Terbit</div>
                <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['active'] ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        
        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Terjadwal</div>
                <div class="text-3xl font-bold text-ink num truncate">{{ number_format(($stats['audiences']['all'] ?? 0), 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-canvas text-muted rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M3 15h6"/><path d="M3 19h6"/><path d="M8 12l1 1 3-3"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Draft</div>
                <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['draft'] ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
        <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full flex-wrap xl:flex-nowrap">
            <div class="relative w-full sm:w-[280px] shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari pengumuman..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
            </div>
            
            <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                    <option value="">Audiens</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
            </div>

            <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                    <option value="">Status</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
            </div>

            <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto shrink-0 flex items-center">
                <button class="flex items-center gap-2 text-sm text-muted font-medium hover:text-ink transition-colors w-full sm:w-auto py-2 sm:py-0 px-3 bg-canvas rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    Pilih tanggal
                </button>
            </div>
        </div>
        <div class="pt-2 xl:pt-0 border-t xl:border-t-0 border-hairline w-full xl:w-auto text-center xl:text-left">
            <button class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors px-3 py-2 xl:py-0">
                Reset
            </button>
        </div>
    </div>

    <!-- Announcement List -->
    <div class="flex-1 overflow-y-auto space-y-4 pb-4">
        @forelse ($announcements as $announcement)
            <div class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col sm:flex-row gap-5 hover:border-brand-300 hover:shadow-md transition-all cursor-pointer group">
                <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center shrink-0 text-brand-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.692 8.718a2.5 2.5 0 0 1 3.585-2.653l6.545 3.09c.81.383.81 1.542 0 1.926l-6.545 3.09a2.5 2.5 0 0 1-3.585-2.653V8.718Z"/><path d="M5 8h4v8H5z"/><path d="M7 16v4"/></svg>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest {{ $announcement->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-canvas text-muted' }} uppercase">
                            {{ $announcement->is_active ? 'Terbit' : 'Nonaktif' }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-brand-50 text-brand-600 uppercase">
                            {{ $announcement->audience }}
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1.5 group-hover:text-brand-600 transition-colors">{{ $announcement->title }}</h3>
                    <p class="text-sm text-muted leading-relaxed mb-4 max-w-3xl">{{ \Illuminate\Support\Str::limit($announcement->content, 180) }}</p>
                    <div class="flex flex-wrap items-center gap-y-2 gap-x-5 text-xs text-muted font-medium">
                        <div>Diterbitkan: {{ optional($announcement->published_at ?? $announcement->created_at)->format('d M Y') }}</div>
                        <div>Oleh: {{ $announcement->creator?->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="shrink-0 flex flex-col gap-2">
                    <form method="POST" action="{{ route('hrd.announcements.update', $announcement) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="title" value="{{ $announcement->title }}">
                        <input type="hidden" name="content" value="{{ $announcement->content }}">
                        <input type="hidden" name="audience" value="{{ $announcement->audience }}">
                        <input type="hidden" name="published_at" value="{{ optional($announcement->published_at ?? now())->format('Y-m-d H:i:s') }}">
                        <input type="hidden" name="expires_at" value="{{ optional($announcement->expires_at)->format('Y-m-d H:i:s') }}">
                        <input type="hidden" name="is_active" value="1">
                        <button class="px-3 py-1.5 bg-brand-50 text-brand-600 text-xs font-bold rounded-lg hover:bg-brand-100">Update/Aktifkan</button>
                    </form>
                    <form method="POST" action="{{ route('hrd.announcements.destroy', $announcement) }}" onsubmit="return confirm('Nonaktifkan pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1.5 bg-red-50 text-danger text-xs font-bold rounded-lg hover:bg-red-100">Nonaktifkan</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-surface border border-hairline rounded-2xl p-8 text-center text-muted">Belum ada pengumuman.</div>
        @endforelse

        <div class="py-4 flex flex-col sm:flex-row items-center justify-between text-sm text-muted gap-3 sm:gap-0 mt-4 border-t border-hairline">
            <span>Menampilkan {{ $announcements->firstItem() ?? 0 }}-{{ $announcements->lastItem() ?? 0 }} dari {{ $announcements->total() }}</span>
            <div class="flex items-center gap-2">
                <span>{{ $announcements->currentPage() }} / {{ $announcements->lastPage() }}</span>
            </div>
        </div>
    </div>

    <!-- Right Drawer Panel (Buat Pengumuman) -->
    <!-- Position absolute or fixed to overlay properly over the content since the parent is flex-col -->
    <form id="panelBuatPengumuman" method="POST" action="{{ route('hrd.announcements.store') }}" class="fixed inset-y-0 right-0 z-50 hidden w-full sm:w-[460px] bg-surface border-l border-hairline shadow-2xl flex-col h-full overflow-hidden transform transition-transform">
        @csrf
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink mb-1">Buat Pengumuman</h2>
                <p class="text-[13px] text-muted leading-relaxed">Sebarkan informasi penting ke audiens target.</p>
            </div>
            <button type="button" onclick="const p = document.getElementById('panelBuatPengumuman'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1 -mr-2 transition-colors rounded-lg hover:bg-canvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-surface">
            
            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Judul Pengumuman</label>
                <input type="text" name="title" placeholder="Masukkan judul..." class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Isi Pengumuman</label>
                <textarea name="content" placeholder="Tuliskan pesan Anda di sini..." rows="6" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none"></textarea>
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Target Audiens</label>
                <div class="relative">
                    <select name="audience" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                        <option value="" disabled selected>Pilih target audiens</option>
                        <option value="all">Semua Pegawai</option>
                        <option value="employee">Pegawai</option>
                        <option value="hrd">HRD</option>
                        <option value="finance">Keuangan</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Status / Waktu Rilis</label>
                <div class="flex bg-canvas p-1 rounded-xl">
                    <button type="button" class="flex-1 py-1.5 text-sm font-bold bg-surface text-brand-600 rounded-lg shadow-sm">
                        Terbitkan
                    </button>
                    <button type="button" class="flex-1 py-1.5 text-sm font-medium text-muted hover:text-ink rounded-lg transition-colors">
                        Jadwalkan
                    </button>
                    <button type="button" class="flex-1 py-1.5 text-sm font-medium text-muted hover:text-ink rounded-lg transition-colors">
                        Simpan Draft
                    </button>
                </div>
            </div>
            
            <!-- Toggle Checkbox -->
            <label class="flex items-start gap-3 cursor-pointer group mt-2">
                <div class="relative flex items-start mt-0.5">
                    <input type="checkbox" name="is_active" value="1" checked class="peer sr-only">
                    <div class="w-5 h-5 rounded border border-hairline bg-surface peer-checked:bg-brand-600 peer-checked:border-brand-600 transition-colors"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity"><path d="M20 6 9 17l-5-5"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors">Tandai sebagai Penting</div>
                    <div class="text-xs text-muted mt-0.5">Pengumuman akan disematkan di paling atas.</div>
                </div>
            </label>

        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button type="button" onclick="const p = document.getElementById('panelBuatPengumuman'); p.classList.add('hidden'); p.classList.remove('flex');" class="px-6 py-2.5 rounded-xl text-sm font-bold text-ink bg-surface border border-hairline hover:bg-canvas transition-colors w-full sm:w-auto">
                Batal
            </button>
            <input type="hidden" name="published_at" value="{{ now()->toDateTimeString() }}">
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors w-full sm:w-auto flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9 22 2z"/></svg>
                Terbitkan
            </button>
        </div>
    </form>
</div>
@endsection

