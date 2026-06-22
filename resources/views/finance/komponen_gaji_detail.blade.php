@extends('layouts.finance')

@section('title', 'Detail Komponen Gaji - SKN Superapp')

@php
    $periodLabel = \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y');
    $deductionMap = $payroll?->deductions?->keyBy('type') ?? collect();
    $deductionAmount = function (array $types) use ($deductionMap) {
        foreach ($types as $type) {
            if ($deductionMap->has($type)) {
                return (int) $deductionMap[$type]->amount;
            }
        }

        return 0;
    };
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <a href="{{ route('finance.payroll.page', ['period' => $period]) }}" class="text-sm font-black text-brand-600">Kembali ke Penggajian</a>
        <h1 class="text-3xl font-black text-ink tracking-tight mt-3">Detail Komponen Gaji</h1>
    </div>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl font-black">{{ strtoupper(substr($employee->name, 0, 2)) }}</div>
            <div>
                <h2 class="text-xl font-black text-ink">{{ $employee->name }}</h2>
                <p class="text-sm text-muted font-semibold">NIK {{ $employee->nik }} - {{ $employee->department?->name ?? '-' }} - {{ $employee->jobClass?->name ?? '-' }}</p>
            </div>
        </div>
        <form method="GET" action="{{ route('finance.salary-components.detail', $employee) }}">
            <input type="month" name="period" value="{{ $period }}" onchange="this.form.submit()" class="bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
        </form>
    </section>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="rounded-2xl bg-canvas p-4">
                <div class="text-[10px] font-black text-brand-600 uppercase tracking-widest mb-1">Langkah 1</div>
                <div class="font-black text-ink">Set Gaji Aktual</div>
                <p class="text-xs text-muted mt-1">Isi gaji sesuai rentang kelas HRD.</p>
            </div>
            <div class="rounded-2xl bg-canvas p-4">
                <div class="text-[10px] font-black text-brand-600 uppercase tracking-widest mb-1">Langkah 2</div>
                <div class="font-black text-ink">Generate Pegawai Ini</div>
                <p class="text-xs text-muted mt-1">Hitung ulang payroll hanya untuk pegawai ini.</p>
            </div>
            <div class="rounded-2xl bg-canvas p-4">
                <div class="text-[10px] font-black text-brand-600 uppercase tracking-widest mb-1">Langkah 3</div>
                <div class="font-black text-ink">Finalisasi</div>
                <p class="text-xs text-muted mt-1">Kunci slip setelah THP dicek.</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-[360px_1fr] gap-6">
        <div class="bg-ink rounded-2xl p-6 text-white shadow-sm">
            <div class="text-xs font-black uppercase tracking-[0.24em] text-white/60 mb-2">Langkah 1</div>
            <h2 class="text-xl font-black">Set Gaji Aktual</h2>
            <p class="text-sm text-white/70 mt-2">HRD hanya menentukan rentang kelas. Finance memilih nominal aktual pegawai untuk periode ini.</p>
            <div class="mt-5 rounded-2xl bg-white/10 border border-white/15 p-4">
                <p class="text-xs font-black text-white/60 uppercase tracking-widest mb-1">Rentang {{ $employee->jobClass?->name ?? 'Kelas Jabatan' }}</p>
                <p class="font-black num">Rp{{ number_format($employee->jobClass?->min_salary ?? 0, 0, ',', '.') }} - Rp{{ number_format($employee->jobClass?->max_salary ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-white/60 mt-1">Default tunjangan Rp{{ number_format($employee->jobClass?->default_allowance ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
            <form class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4" data-salary-component-form action="{{ route('api.finance.salary-components.store') }}" method="POST">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                <input type="hidden" name="period" value="{{ $period }}">
                <div>
                    <label class="block text-xs font-black text-muted uppercase tracking-widest mb-2">Gaji Pokok Aktual</label>
                    <input type="number" name="base_salary" value="{{ $salaryComponent?->base_salary ?? $payroll?->base_salary ?? $employee->jobClass?->min_salary ?? 0 }}" data-min-salary="{{ $employee->jobClass?->min_salary ?? 0 }}" data-max-salary="{{ $employee->jobClass?->max_salary ?? 999999999 }}" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-3 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
                </div>
                <div>
                    <label class="block text-xs font-black text-muted uppercase tracking-widest mb-2">Tunjangan Tetap</label>
                    <input type="number" name="fixed_allowance" value="{{ $salaryComponent?->fixed_allowance ?? $payroll?->fixed_allowance ?? $employee->jobClass?->default_allowance ?? 0 }}" min="0" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-3 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
                </div>
                <div>
                    <label class="block text-xs font-black text-muted uppercase tracking-widest mb-2">Pinjaman/Potongan Manual</label>
                    <input type="number" name="loan_deduction" value="{{ $salaryComponent?->loan_deduction ?? 0 }}" min="0" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-3 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
                </div>
                <input type="hidden" name="bpjs_health_deduction" value="{{ $salaryComponent?->bpjs_health_deduction ?? 0 }}">
                <input type="hidden" name="bpjs_employment_deduction" value="{{ $salaryComponent?->bpjs_employment_deduction ?? 0 }}">
                <input type="hidden" name="pph21_deduction" value="{{ $salaryComponent?->pph21_deduction ?? 0 }}">
                <input type="hidden" name="late_deduction" value="{{ $salaryComponent?->late_deduction ?? 0 }}">
                <input type="hidden" name="other_deduction" value="{{ $salaryComponent?->other_deduction ?? 0 }}">
                <input type="hidden" name="notes" value="Diatur Finance dari Detail Komponen Gaji">
                <div class="md:col-span-2 xl:col-span-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <p class="text-sm text-muted">Setelah disimpan, klik Generate Payroll agar nominal baru masuk ke perhitungan THP.</p>
                    <button class="bg-brand-600 text-white px-5 py-2.5 rounded-xl text-sm font-black hover:bg-brand-700" type="submit">Simpan Gaji Aktual</button>
                </div>
                <div class="md:col-span-2 xl:col-span-3 hidden rounded-2xl border px-4 py-3 text-sm font-bold" data-salary-message></div>
            </form>
        </div>
    </section>

    @if (! $payroll)
        <section class="bg-surface rounded-2xl border border-dashed border-hairline p-10 text-center">
            <div class="text-xs font-black uppercase tracking-[0.24em] text-brand-600 mb-2">Langkah 2</div>
            <h2 class="text-xl font-black text-ink">Payroll belum digenerate</h2>
            <p class="text-muted mt-2">Simpan gaji aktual dulu, lalu generate payroll periode {{ $periodLabel }}.</p>
            <form method="POST" action="{{ route('api.finance.payrolls.generate') }}" data-detail-generate-payroll class="mt-5 inline-flex">
                @csrf
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                <button class="bg-brand-600 text-white px-5 py-2.5 rounded-xl text-sm font-black" type="submit">Generate Payroll Pegawai Ini</button>
            </form>
        </section>
    @else
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 space-y-6">
                <section class="bg-surface rounded-2xl border border-hairline shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-hairline flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-black">+</span>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-brand-600">Langkah 2 - Hasil Generate</div>
                            <h2 class="text-lg font-black text-ink">Penghasilan</h2>
                        </div>
                    </div>
                    <div class="divide-y divide-hairline">
                        <div class="px-6 py-5 flex justify-between gap-4">
                            <div><p class="font-bold text-ink">Gaji Pokok</p><p class="text-sm text-muted">Acuan dari kelas jabatan {{ $employee->jobClass?->name ?? '-' }}</p></div>
                            <div class="text-right font-black num">Rp{{ number_format($payroll->base_salary, 0, ',', '.') }}</div>
                        </div>
                        <div class="px-6 py-5 flex justify-between gap-4">
                            <div><p class="font-bold text-ink">Tunjangan Tetap</p><p class="text-sm text-muted">Default allowance kelas jabatan</p></div>
                            <div class="text-right font-black num">Rp{{ number_format($payroll->fixed_allowance, 0, ',', '.') }}</div>
                        </div>
                        <div class="px-6 py-5 flex justify-between gap-4">
                            <div>
                                <p class="font-bold text-ink">Honor Lembur</p>
                                <p class="text-sm text-muted">{{ number_format($payroll->approved_overtime_hours, 2, ',', '.') }} jam - disetujui HRD</p>
                            </div>
                            <div class="text-right font-black text-brand-600 num">+Rp{{ number_format($payroll->overtime_pay, 0, ',', '.') }}</div>
                        </div>
                        <div class="px-6 py-5 bg-brand-50 flex justify-between gap-4">
                            <p class="font-black text-ink">Total Penghasilan</p>
                            <p class="font-black text-xl num">Rp{{ number_format($payroll->gross_salary, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </section>

                @if ($payroll->status !== 'final')
                    <section class="bg-brand-50 border border-brand-100 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-brand-600">Aksi Payroll Pegawai</div>
                            <h2 class="font-black text-ink mt-1">Generate ulang atau finalisasi payroll ini</h2>
                            <p class="text-sm text-muted mt-1">Generate ulang aman selama masih draft. Finalisasi akan mengunci slip periode ini.</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <form method="POST" action="{{ route('api.finance.payrolls.generate') }}" data-detail-generate-payroll>
                                @csrf
                                <input type="hidden" name="period" value="{{ $period }}">
                                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                <button class="bg-surface border border-brand-200 text-brand-700 px-5 py-2.5 rounded-xl text-sm font-black hover:bg-brand-50" type="submit">Generate Ulang</button>
                            </form>
                            <button class="bg-brand-600 text-white px-5 py-2.5 rounded-xl text-sm font-black hover:bg-brand-700" data-detail-finalize-url="{{ route('api.finance.payrolls.finalize', $payroll) }}">Finalisasi</button>
                        </div>
                    </section>
                @endif

                <section class="bg-surface rounded-2xl border border-hairline shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-hairline flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-red-50 text-danger flex items-center justify-center font-black">-</span>
                        <h2 class="text-lg font-black text-ink">Potongan</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-0 divide-y md:divide-y-0 md:divide-x divide-hairline">
                        <div class="p-6 space-y-4">
                            @foreach ([
                                ['types' => ['bpjs_health', 'bpjs_kesehatan'], 'label' => 'BPJS Kesehatan'],
                                ['types' => ['bpjs_employment', 'bpjs_ketenagakerjaan'], 'label' => 'BPJS Ketenagakerjaan'],
                                ['types' => ['pph21'], 'label' => 'PPh 21'],
                            ] as $item)
                                <div class="flex justify-between gap-4">
                                    <span class="font-semibold text-ink">{{ $item['label'] }}</span>
                                    <span class="font-black text-danger num">-Rp{{ number_format($deductionAmount($item['types']), 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between gap-4">
                                <span class="font-semibold text-ink">Keterlambatan</span>
                                <span class="font-black text-danger num">-Rp{{ number_format($deductionAmount(['late']), 0, ',', '.') }}</span>
                            </div>
                            <p class="text-sm text-muted">Bersumber dari rekap absensi. Koreksi data tetap berada di HRD.</p>
                            <div class="flex justify-between gap-4">
                                <span class="font-semibold text-ink">Potongan Pegawai</span>
                                <span class="font-black text-danger num">-Rp{{ number_format($deductionAmount(['other', 'loan']), 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-5 bg-red-50 flex justify-between gap-4">
                        <p class="font-black text-danger">Total Potongan</p>
                        <p class="font-black text-xl text-danger num">-Rp{{ number_format($payroll->total_deductions, 0, ',', '.') }}</p>
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="bg-ink rounded-2xl p-6 text-white shadow-sm">
                    <p class="text-white/70 font-bold mb-2">Take-Home Pay {{ $periodLabel }}</p>
                    <p class="text-4xl font-black num">Rp{{ number_format($payroll->take_home_pay, 0, ',', '.') }}</p>
                    <div class="mt-6 rounded-xl bg-white/10 border border-white/15 p-4 text-sm text-white/80">
                        Slip {{ $payroll->status === 'final' ? 'sudah final dan terkunci' : 'masih draft, finalisasi dari halaman payroll' }}.
                    </div>
                    @if ($payroll->status === 'final')
                        <a href="{{ route('payroll.download-pdf', $payroll) }}" class="mt-4 block text-center bg-white text-ink hover:bg-white/90 rounded-xl py-3 font-black transition active:scale-95 shadow-md">Unduh Slip PDF</a>
                    @endif
                    <a href="{{ route('api.finance.exports.payroll', ['period' => $period]) }}" class="mt-4 block text-center bg-white/10 border border-white/20 hover:bg-white/15 rounded-xl py-3 font-black">Export Rekap CSV</a>
                </section>

                <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
                    <h2 class="text-lg font-black text-ink mb-4">Audit Payroll</h2>
                    <div class="space-y-4">
                        @forelse ($payroll->histories->sortByDesc('created_at') as $history)
                            <div class="border-l-4 border-brand-600 pl-3">
                                <p class="font-black text-sm text-ink">{{ ucfirst($history->new_status) }}</p>
                                <p class="text-xs text-muted">{{ $history->note }}</p>
                                <p class="text-[11px] text-muted mt-1">{{ $history->created_at?->translatedFormat('d M Y H:i') }} oleh {{ $history->changedBy?->name ?? 'Sistem' }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-muted">Belum ada riwayat status.</p>
                        @endforelse
                    </div>
                </section>

                <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
                    <h2 class="text-lg font-black text-ink mb-4">Riwayat Slip</h2>
                    <div class="space-y-3">
                        @foreach ($latestPayrolls as $item)
                            <div class="flex justify-between gap-3 rounded-xl border border-hairline p-3">
                                <div><p class="font-bold text-ink">{{ $item->period }}</p><p class="text-xs text-muted">{{ ucfirst($item->status) }}</p></div>
                                <p class="font-black num">Rp{{ number_format($item->take_home_pay, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            </aside>
        </div>

        <section class="bg-brand-50 border border-brand-100 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <p class="font-black text-brand-700 tracking-widest text-sm uppercase">Gaji pokok + tunjangan + honor lembur - potongan = take-home pay</p>
            <a href="{{ route('finance.payroll.page', ['period' => $period]) }}" class="bg-brand-600 text-white px-5 py-2.5 rounded-xl text-sm font-black text-center">Buka Payroll</a>
        </section>
    @endif
</div>

<script>
    document.querySelectorAll('[data-salary-component-form]').forEach((form) => {
        const messageBox = form.querySelector('[data-salary-message]');
        const salaryInput = form.querySelector('[name="base_salary"]');

        function showMessage(message, type = 'info') {
            messageBox.textContent = message;
            messageBox.classList.remove('hidden', 'bg-red-50', 'border-red-100', 'text-danger', 'bg-emerald-50', 'border-emerald-100', 'text-emerald-700', 'bg-brand-50', 'border-brand-100', 'text-brand-700');

            if (type === 'success') {
                messageBox.classList.add('bg-emerald-50', 'border-emerald-100', 'text-emerald-700');
            } else if (type === 'warning') {
                messageBox.classList.add('bg-red-50', 'border-red-100', 'text-danger');
            } else {
                messageBox.classList.add('bg-brand-50', 'border-brand-100', 'text-brand-700');
            }
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            const oldText = button.textContent;
            const salary = Number(salaryInput.value || 0);
            const minSalary = Number(salaryInput.dataset.minSalary || 0);
            const maxSalary = Number(salaryInput.dataset.maxSalary || 999999999);

            if (salary < minSalary || salary > maxSalary) {
                showMessage(`Gaji aktual belum bisa disimpan. Nominal harus berada di rentang kelas jabatan: Rp${minSalary.toLocaleString('id-ID')} - Rp${maxSalary.toLocaleString('id-ID')}.`, 'warning');
                salaryInput.focus();
                return;
            }

            button.disabled = true;
            button.textContent = 'Menyimpan...';
            showMessage('Menyimpan gaji aktual pegawai...', 'info');

            try {
                await window.axios.post(form.action, Object.fromEntries(new FormData(form).entries()));
                button.textContent = 'Tersimpan';
                showMessage('Gaji aktual tersimpan. Generate ulang payroll agar nilai baru masuk ke THP.', 'success');
                setTimeout(() => window.location.reload(), 600);
            } catch (error) {
                showMessage(error.response?.data?.message || 'Gaji aktual belum bisa disimpan. Periksa kembali nominal dan rentang kelas jabatan.', 'warning');
                button.disabled = false;
                button.textContent = oldText;
            }
        });
    });

    document.querySelectorAll('[data-detail-generate-payroll]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            const oldText = button.textContent;
            button.disabled = true;
            button.textContent = 'Generate...';

            try {
                await window.axios.post(form.action, Object.fromEntries(new FormData(form).entries()));
                window.location.reload();
            } catch (error) {
                alert(error.response?.data?.message || 'Generate payroll pegawai gagal.');
                button.disabled = false;
                button.textContent = oldText;
            }
        });
    });

    document.querySelectorAll('[data-detail-finalize-url]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (!confirm('Finalisasi payroll pegawai ini? Slip periode ini akan dikunci.')) return;

            const oldText = button.textContent;
            button.disabled = true;
            button.textContent = 'Finalisasi...';

            try {
                await window.axios.post(button.dataset.detailFinalizeUrl);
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
