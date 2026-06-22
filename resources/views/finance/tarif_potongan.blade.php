@extends('layouts.finance')

@section('title', 'Tarif & Potongan - SKN Superapp')

@php
    $periodLabel = \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y');
    $multiplier = (float) ($overtimeRate?->multiplier ?? 1.5);
@endphp

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.24em] text-brand-600 mb-2">Payroll Rules</p>
            <h1 class="text-3xl font-black text-ink tracking-tight">Tarif & Potongan</h1>
            <p class="text-muted mt-1">Pengaturan ringkas yang dipakai Finance saat payroll periode {{ $periodLabel }}.</p>
        </div>
        <span class="inline-flex rounded-xl border border-brand-200 bg-brand-50 px-4 py-2 text-sm font-black text-brand-700 w-max">Periode Aktif: {{ $periodLabel }}</span>
    </div>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <h2 class="text-xl font-black text-ink">Lembur</h2>
                <p class="text-sm text-muted mt-1">Sederhana tapi tetap teknis: Finance mengatur multiplier, sistem menghitung tarif dari gaji pokok.</p>

                <form class="mt-5 space-y-4" data-ajax-form action="{{ route('api.finance.overtime-rates.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="name" value="Rumus Lembur 1/173 Default">
                    <input type="hidden" name="calculation_type" value="monthly_salary_divisor">
                    <input type="hidden" name="salary_divisor" value="173">
                    <input type="hidden" name="effective_from" value="{{ \Carbon\Carbon::createFromFormat('Y-m', $period)->startOfMonth()->toDateString() }}">
                    <input type="hidden" name="is_active" value="1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-muted uppercase tracking-widest mb-2">Pembagi Upah</label>
                            <input type="number" value="173" readonly class="w-full bg-canvas border border-hairline rounded-xl px-4 py-3 text-sm font-bold text-muted">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-muted uppercase tracking-widest mb-2">Multiplier</label>
                            <select name="multiplier" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-3 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
                                <option value="1.5" @selected(round($multiplier, 2) === 1.50)>1.5x - Hari kerja</option>
                                <option value="2" @selected(round($multiplier, 2) === 2.00)>2x - Hari libur</option>
                            </select>
                        </div>
                    </div>
                    <button class="bg-brand-600 text-white px-5 py-2.5 rounded-xl font-black text-sm hover:bg-brand-700" type="submit">Simpan Aturan Lembur</button>
                </form>
            </div>
            <div class="rounded-2xl bg-brand-50 border border-brand-100 p-5">
                <p class="text-xs font-black text-brand-700 uppercase tracking-widest mb-2">Rumus</p>
                <p class="text-lg font-black text-ink">Honor lembur = jam approved HRD x (gaji pokok / 173) x multiplier</p>
                <p class="text-sm text-muted mt-3">Contoh gaji Rp5.000.000, lembur 2 jam, multiplier {{ number_format($multiplier, 2, ',', '.') }}: sekitar Rp{{ number_format(round(2 * (5000000 / 173) * $multiplier), 0, ',', '.') }}.</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
            <h2 class="text-xl font-black text-ink">BPJS Indonesia</h2>
            <p class="text-sm text-muted mt-1">Potongan pekerja yang masuk pengurang THP.</p>

            <div class="mt-5 space-y-3">
                <div class="rounded-xl border border-hairline p-4">
                    <div class="flex justify-between gap-4">
                        <span class="font-black text-ink">BPJS Kesehatan PPU</span>
                        <span class="font-black text-danger">1%</span>
                    </div>
                    <p class="text-sm text-muted mt-1">Total iuran 5% dari upah: 4% pemberi kerja, 1% pekerja. Dasar upah dibatasi maksimal Rp12.000.000.</p>
                </div>
                <div class="rounded-xl border border-hairline p-4">
                    <div class="flex justify-between gap-4">
                        <span class="font-black text-ink">BPJS Ketenagakerjaan JHT</span>
                        <span class="font-black text-danger">2%</span>
                    </div>
                    <p class="text-sm text-muted mt-1">Porsi pekerja JHT 2%, pemberi kerja 3,7%.</p>
                </div>
                <div class="rounded-xl border border-hairline p-4">
                    <div class="flex justify-between gap-4">
                        <span class="font-black text-ink">BPJS Ketenagakerjaan JP</span>
                        <span class="font-black text-danger">1%</span>
                    </div>
                    <p class="text-sm text-muted mt-1">Porsi pekerja JP 1%, pemberi kerja 2%.</p>
                </div>
            </div>
        </div>

        <div class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
            <h2 class="text-xl font-black text-ink">PPh 21 Indonesia</h2>
            <p class="text-sm text-muted mt-1">MVP memakai simulasi tahunan Pasal 17 UU HPP dengan PTKP TK/0.</p>

            <div class="mt-5 overflow-hidden rounded-xl border border-hairline">
                <div class="grid grid-cols-2 bg-canvas text-xs text-muted font-black uppercase tracking-widest">
                    <div class="p-3">PKP Tahunan</div>
                    <div class="p-3 text-right">Tarif</div>
                </div>
                @foreach ([
                    ['0 - Rp60 juta', '5%'],
                    ['>Rp60 juta - Rp250 juta', '15%'],
                    ['>Rp250 juta - Rp500 juta', '25%'],
                    ['>Rp500 juta - Rp5 miliar', '30%'],
                    ['>Rp5 miliar', '35%'],
                ] as [$range, $rate])
                    <div class="grid grid-cols-2 border-t border-hairline">
                        <div class="p-3 font-bold">{{ $range }}</div>
                        <div class="p-3 text-right font-black text-danger">{{ $rate }}</div>
                    </div>
                @endforeach
            </div>
            <p class="mt-4 text-sm text-muted">PTKP default simulasi: TK/0 Rp54.000.000 per tahun. Untuk demo lanjutan, status PTKP bisa ditambah di profil pegawai.</p>
        </div>
    </section>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
        <h2 class="text-xl font-black text-ink">Keterlambatan & Preview THP</h2>
        <div class="mt-5 grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-canvas p-5">
                <p class="text-xs font-black text-muted uppercase tracking-widest mb-2">Potongan Telat MVP</p>
                <p class="text-2xl font-black text-danger">Rp1.000 / menit</p>
                <p class="text-sm text-muted mt-2">Menit telat berasal dari rekap absensi HRD.</p>
            </div>
            <div class="rounded-2xl bg-brand-50 border border-brand-100 p-5">
                <p class="text-xs font-black text-brand-700 uppercase tracking-widest mb-2">Simulasi</p>
                <p class="font-black text-ink">Gaji Rp5.000.000 + lembur 2 jam - telat 25 menit</p>
                <p class="text-sm text-muted mt-2">BPJS dan pajak dihitung backend saat payroll digenerate.</p>
            </div>
            <div class="rounded-2xl bg-ink p-5 text-white">
                <p class="text-xs font-black text-white/70 uppercase tracking-widest mb-2">Estimasi Dampak</p>
                <p class="text-sm text-white/80">Lembur +Rp{{ number_format(round(2 * (5000000 / 173) * $multiplier), 0, ',', '.') }}</p>
                <p class="text-sm text-white/80">Telat -Rp25.000</p>
                <p class="text-2xl font-black mt-2">THP mengikuti payroll</p>
            </div>
        </div>
    </section>

    <section class="bg-brand-50 border border-brand-100 rounded-2xl p-5">
        <h2 class="font-black text-brand-700">Catatan implementasi</h2>
        <p class="text-sm text-muted mt-2">Angka statutory ini dipakai sebagai aturan MVP payroll. Perhitungan PPh 21 dibuat sederhana untuk demo, bukan pengganti kalkulator pajak resmi.</p>
    </section>
</div>

<script>
    document.querySelectorAll('[data-ajax-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            const oldText = button.textContent;
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                await window.axios.post(form.action, Object.fromEntries(new FormData(form).entries()));
                button.textContent = 'Tersimpan';
                setTimeout(() => window.location.reload(), 500);
            } catch (error) {
                alert(error.response?.data?.message || 'Aturan lembur gagal disimpan.');
                button.disabled = false;
                button.textContent = oldText;
            }
        });
    });
</script>
@endsection
