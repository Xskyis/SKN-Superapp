@extends('layouts.finance')

@section('title', 'Payroll - SKN Superapp')

@php
    $periodLabel = \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y');
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.24em] text-brand-600 mb-2">Payroll Processing</p>
            <h1 class="text-3xl font-black text-ink tracking-tight">Payroll</h1>
            <p class="text-muted mt-1">Satu tempat untuk set komponen gaji, generate payroll, cek THP, dan finalisasi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('finance.payroll.page') }}">
                <input type="month" name="period" value="{{ $period }}" onchange="this.form.submit()" class="bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
            </form>
            <a href="{{ route('api.finance.exports.payroll', ['period' => $period]) }}" class="bg-surface border border-brand-200 hover:bg-brand-50 text-brand-700 px-5 py-2.5 rounded-xl text-sm font-black transition shadow-sm">Export CSV</a>
        </div>
    </div>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="rounded-2xl bg-canvas p-4">
                <div class="text-[10px] font-black text-brand-600 uppercase tracking-widest mb-1">Langkah 1</div>
                <div class="font-black text-ink">Pilih Pegawai</div>
                <p class="text-xs text-muted mt-1">Klik Detail pada row pegawai.</p>
            </div>
            <div class="rounded-2xl bg-canvas p-4">
                <div class="text-[10px] font-black text-brand-600 uppercase tracking-widest mb-1">Langkah 2</div>
                <div class="font-black text-ink">Set & Generate</div>
                <p class="text-xs text-muted mt-1">Atur gaji aktual lalu generate payroll pegawai itu.</p>
            </div>
            <div class="rounded-2xl bg-canvas p-4">
                <div class="text-[10px] font-black text-brand-600 uppercase tracking-widest mb-1">Langkah 3</div>
                <div class="font-black text-ink">Cek & Finalisasi</div>
                <p class="text-xs text-muted mt-1">Cek THP dan kunci slip dari halaman detail.</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Gaji Pokok</p>
            <p class="text-2xl font-black num">Rp{{ number_format($stats['total_base_salary'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Honor Lembur</p>
            <p class="text-2xl font-black num">Rp{{ number_format($stats['total_overtime_pay'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-muted mt-1">Approved HRD only</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Potongan</p>
            <p class="text-2xl font-black text-danger num">Rp{{ number_format($stats['total_deductions'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-ink rounded-2xl p-5 border border-ink text-white shadow-sm">
            <p class="text-xs text-white/70 font-bold uppercase tracking-widest mb-2">Take Home Pay</p>
            <p class="text-2xl font-black num">Rp{{ number_format($stats['total_take_home_pay'], 0, ',', '.') }}</p>
        </div>
    </section>

    <section class="bg-surface border border-hairline rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="text-[10px] font-black uppercase tracking-widest text-brand-600">Daftar Penggajian</div>
                <h2 class="text-lg font-black text-ink">1 Row Pegawai, Semua Proses di Detail</h2>
                <p class="text-sm text-muted">Halaman ini hanya daftar ringkas. Set gaji, generate, dan finalisasi dilakukan di detail pegawai.</p>
            </div>
            <span class="text-xs font-black text-muted uppercase tracking-widest">{{ $employees->count() }} pegawai aktif ditampilkan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left">
                <thead class="bg-canvas border-b border-hairline">
                    <tr class="text-[11px] font-black text-muted uppercase tracking-widest">
                        <th class="py-4 px-6">Pegawai</th>
                        <th class="py-4 px-6">Kelas Jabatan</th>
                        <th class="py-4 px-6">Rentang HRD</th>
                        <th class="py-4 px-6 text-right">THP</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline text-sm">
                    @forelse ($employees as $employee)
                        @php $employeePayroll = $employee->payrolls->first(); @endphp
                        <tr class="hover:bg-canvas/50">
                            <td class="py-4 px-6">
                                <div class="font-black text-ink">{{ $employee->name }}</div>
                                <div class="text-xs text-muted font-semibold">{{ $employee->nik }} - {{ $employee->department?->name ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6 font-bold">{{ $employee->jobClass?->name ?? '-' }}</td>
                            <td class="py-4 px-6 num">Rp{{ number_format($employee->jobClass?->min_salary ?? 0, 0, ',', '.') }} - Rp{{ number_format($employee->jobClass?->max_salary ?? 0, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-right font-black num">Rp{{ number_format($employeePayroll?->take_home_pay ?? 0, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                @if (! $employeePayroll)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black bg-gray-100 text-muted">Belum Generate</span>
                                @elseif ($employeePayroll->status === 'final')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700">Final</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-50 text-amber-700">Draft</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('finance.salary-components.detail', ['employee' => $employee, 'period' => $period]) }}" class="inline-flex px-3 py-2 rounded-lg bg-brand-600 text-white text-xs font-black hover:bg-brand-700">Detail</a>
                                    @if ($employeePayroll && $employeePayroll->status === 'final')
                                        <a href="{{ route('payroll.download-pdf', $employeePayroll) }}" class="inline-flex px-3 py-2 rounded-lg bg-surface border border-hairline text-brand-600 text-xs font-black hover:bg-brand-50 hover:border-brand-200 transition">Slip PDF</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-muted font-semibold">Belum ada pegawai aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="bg-surface border border-hairline rounded-2xl shadow-sm overflow-hidden hidden">
        <div class="px-6 py-5 border-b border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="text-[10px] font-black uppercase tracking-widest text-brand-600">Langkah 2 & 3 - Generate dan Finalisasi</div>
                <h2 class="text-lg font-black text-ink">Pemrosesan Payroll</h2>
                <p class="text-sm text-muted">Rumus: gaji pokok + tunjangan + honor lembur - potongan = THP.</p>
            </div>
            <div class="flex gap-2 text-xs font-black">
                <span class="rounded-full bg-emerald-50 text-emerald-700 px-3 py-1">{{ $stats['final_count'] }} Final</span>
                <span class="rounded-full bg-amber-50 text-amber-700 px-3 py-1">{{ $stats['draft_count'] }} Draft</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1080px] text-left">
                <thead class="bg-canvas border-b border-hairline">
                    <tr class="text-[11px] font-black text-muted uppercase tracking-widest">
                        <th class="py-4 px-6">Pegawai</th>
                        <th class="py-4 px-6 text-right">Gaji Pokok</th>
                        <th class="py-4 px-6 text-right">Tunjangan</th>
                        <th class="py-4 px-6 text-right">Lembur</th>
                        <th class="py-4 px-6 text-right">Potongan</th>
                        <th class="py-4 px-6 text-right">THP</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline text-sm">
                    @forelse ($payrolls as $payroll)
                        <tr class="hover:bg-canvas/50 transition" id="payroll-{{ $payroll->id }}">
                            <td class="py-4 px-6">
                                <div class="font-black text-ink">{{ $payroll->employee?->name ?? '-' }}</div>
                                <div class="text-xs text-muted font-semibold">{{ $payroll->employee?->nik }} - {{ $payroll->employee?->department?->name ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6 text-right num font-bold">Rp{{ number_format($payroll->base_salary, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-right num font-bold">Rp{{ number_format($payroll->fixed_allowance, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-right num font-bold text-brand-600">Rp{{ number_format($payroll->overtime_pay, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-right num font-bold text-danger">-Rp{{ number_format($payroll->total_deductions, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-right num font-black text-ink">Rp{{ number_format($payroll->take_home_pay, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase {{ $payroll->status === 'final' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $payroll->status }}</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('finance.salary-components.detail', ['employee' => $payroll->employee_id, 'period' => $period]) }}" class="px-3 py-1.5 rounded-lg border border-hairline text-xs font-black text-ink hover:bg-canvas">Detail</a>
                                    @if ($payroll->status !== 'final')
                                        <button class="px-3 py-1.5 rounded-lg bg-brand-600 text-white text-xs font-black hover:bg-brand-700" data-finalize-url="{{ route('api.finance.payrolls.finalize', $payroll) }}">Finalisasi</button>
                                    @else
                                        <span class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-black">Terkunci</span>
                                        <a href="{{ route('payroll.download-pdf', $payroll) }}" class="px-3 py-1.5 rounded-lg bg-surface border border-hairline text-brand-600 text-xs font-black hover:bg-brand-50 hover:border-brand-200 transition">Slip PDF</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="text-lg font-black text-ink">Belum ada payroll</div>
                                <p class="text-sm text-muted mt-1">Generate payroll untuk menarik gaji pokok, lembur approved HRD, dan potongan absensi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payrolls->hasPages())
            <div class="px-6 py-4 border-t border-hairline">
                {{ $payrolls->links() }}
            </div>
        @endif
    </section>
</div>

<script>
    document.querySelectorAll('[data-finalize-url]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (!confirm('Finalisasi payroll ini? Nilai gaji akan dikunci sebagai slip periode ini.')) return;

            const oldText = button.textContent;
            button.disabled = true;
            button.textContent = 'Memproses...';

            try {
                await window.axios.post(button.dataset.finalizeUrl);
                window.location.reload();
            } catch (error) {
                alert(error.response?.data?.message || 'Finalisasi payroll gagal.');
                button.disabled = false;
                button.textContent = oldText;
            }
        });
    });
</script>
@endsection
