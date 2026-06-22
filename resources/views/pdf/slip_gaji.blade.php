<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $payroll->employee?->name }} - {{ $payroll->period }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #0F2A54;
            margin: 0;
            padding: 0;
        }
        .header {
            margin-bottom: 25px;
            border-bottom: 2px solid #E3E8EC;
            padding-bottom: 15px;
        }
        .company-name {
            font-size: 18px;
            font-weight: 800;
            color: #1E50F0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .company-sub {
            font-size: 9px;
            color: #757682;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 2px 0 0 0;
        }
        .slip-title {
            font-size: 16px;
            font-weight: 900;
            text-align: right;
            margin: 0;
            color: #0F2A54;
            text-transform: uppercase;
        }
        .slip-period {
            font-size: 11px;
            color: #757682;
            text-align: right;
            margin: 2px 0 0 0;
            font-weight: bold;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 25px;
        }
        .meta-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .meta-label {
            color: #757682;
            font-weight: bold;
            width: 120px;
        }
        .meta-value {
            font-weight: bold;
            color: #0F2A54;
        }
        .section-title {
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            background-color: #EDF2FE;
            color: #1E50F0;
            padding: 6px 10px;
            margin-bottom: 12px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .details-table th {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #757682;
            border-bottom: 1px solid #E3E8EC;
            padding: 8px 10px;
            text-align: left;
        }
        .details-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #E3E8EC;
            color: #0F2A54;
        }
        .amount-col {
            text-align: right;
            font-weight: bold;
        }
        .total-row td {
            font-weight: 800;
            background-color: #F4F5F7;
            border-top: 1px solid #E3E8EC;
            border-bottom: 2px solid #E3E8EC;
        }
        .thp-box {
            background-color: #0F2A54;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 35px;
        }
        .thp-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #A5B4FC;
            margin: 0;
        }
        .thp-amount {
            font-size: 20px;
            font-weight: 900;
            margin: 5px 0 0 0;
        }
        .signatures-table {
            width: 100%;
            margin-top: 50px;
        }
        .signatures-table td {
            text-align: center;
            width: 50%;
        }
        .sig-line {
            margin-top: 60px;
            border-top: 1px solid #757682;
            width: 200px;
            margin-left: auto;
            margin-right: auto;
            padding-top: 5px;
            font-weight: bold;
        }
        .sig-role {
            font-size: 10px;
            color: #757682;
            margin-top: 2px;
        }
    </style>
</head>
<body>

    <!-- Header Table for Layout (avoiding flexbox) -->
    <table style="width: 100%;" class="header">
        <tr>
            <td style="vertical-align: middle;">
                <h1 class="company-name">PT Surya Komponen Nusantara</h1>
                <p class="company-sub">Enterprise Portal HRIS</p>
            </td>
            <td style="text-align: right; vertical-align: middle;">
                <h2 class="slip-title">Slip Gaji Resmi</h2>
                <p class="slip-period">Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $payroll->period)->translatedFormat('F Y') }}</p>
            </td>
        </tr>
    </table>

    <!-- Employee Meta Info -->
    <table class="meta-table">
        <tr>
            <td class="meta-label">NIK / Nama</td>
            <td style="width: 10px;">:</td>
            <td class="meta-value">{{ $payroll->employee?->nik }} / {{ $payroll->employee?->name }}</td>
            
            <td class="meta-label" style="padding-left: 50px;">Departemen</td>
            <td style="width: 10px;">:</td>
            <td class="meta-value">{{ $payroll->employee?->department?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Kelas Jabatan</td>
            <td>:</td>
            <td class="meta-value">{{ $payroll->employee?->jobClass?->name ?? '-' }}</td>
            
            <td class="meta-label" style="padding-left: 50px;">Status Kunci</td>
            <td>:</td>
            <td class="meta-value" style="color: #2E7D5B;">FINAL / DIVERIFIKASI</td>
        </tr>
    </table>

    <!-- Earnings Section -->
    <div class="section-title">A. Penerimaan (Earnings)</div>
    <table class="details-table">
        <thead>
            <tr>
                <th style="width: 70%;">Deskripsi Komponen</th>
                <th style="width: 30%; text-align: right;">Jumlah (Rupiah)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="amount-col">Rp{{ number_format($payroll->base_salary, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Tunjangan Tetap</td>
                <td class="amount-col">Rp{{ number_format($payroll->fixed_allowance, 0, ',', '.') }}</td>
            </tr>
            @if($payroll->overtime_pay > 0)
                <tr>
                    <td>Honor Lembur ({{ number_format($payroll->approved_overtime_hours, 2, ',', '.') }} jam disetujui HRD)</td>
                    <td class="amount-col">Rp{{ number_format($payroll->overtime_pay, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>Total Penerimaan Kotor (Gross Salary)</td>
                <td class="amount-col">Rp{{ number_format($payroll->gross_salary, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Deductions Section -->
    <div class="section-title">B. Potongan (Deductions)</div>
    <table class="details-table">
        <thead>
            <tr>
                <th style="width: 70%;">Deskripsi Komponen</th>
                <th style="width: 30%; text-align: right;">Jumlah (Rupiah)</th>
            </tr>
        </thead>
        <tbody>
            @php $hasDeductions = false; @endphp
            @foreach($payroll->deductions as $deduction)
                @if($deduction->amount > 0)
                    @php $hasDeductions = true; @endphp
                    <tr>
                        <td>{{ $deduction->name }} ({{ $deduction->description ?: 'Potongan Otomatis' }})</td>
                        <td class="amount-col" style="color: #C0392B;">-Rp{{ number_format($deduction->amount, 0, ',', '.') }}</td>
                    </tr>
                @endif
            @endforeach
            @if(!$hasDeductions)
                <tr>
                    <td colspan="2" style="text-align: center; color: #757682; font-style: italic;">Tidak ada potongan pada periode ini.</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>Total Potongan Gaji</td>
                <td class="amount-col" style="color: #C0392B;">-Rp{{ number_format($payroll->total_deductions, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Take Home Pay Box -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
        <tr>
            <td class="thp-box">
                <div class="thp-title">C. Gaji Bersih Diterima (Take Home Pay)</div>
                <div class="thp-amount">Rp{{ number_format($payroll->take_home_pay, 0, ',', '.') }}</div>
                <div style="font-size: 9px; color: #C7D2FE; margin-top: 5px; font-weight: bold;">
                    @php
                        if (!function_exists('terbilang_rupiah')) {
                            function terbilang_rupiah($angka) {
                                $angka = abs($angka);
                                $baca = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
                                $terbilang = "";
                                if ($angka < 12) {
                                    $terbilang = " " . $baca[$angka];
                                } else if ($angka < 20) {
                                    $terbilang = terbilang_rupiah($angka - 10) . " Belas";
                                } else if ($angka < 100) {
                                    $terbilang = terbilang_rupiah(floor($angka / 10)) . " Puluh" . terbilang_rupiah($angka % 10);
                                } else if ($angka < 200) {
                                    $terbilang = " Seratus" . terbilang_rupiah($angka - 100);
                                } else if ($angka < 1000) {
                                    $terbilang = terbilang_rupiah(floor($angka / 100)) . " Ratus" . terbilang_rupiah($angka % 100);
                                } else if ($angka < 2000) {
                                    $terbilang = " Seribu" . terbilang_rupiah($angka - 1000);
                                } else if ($angka < 1000000) {
                                    $terbilang = terbilang_rupiah(floor($angka / 1000)) . " Ribu" . terbilang_rupiah($angka % 1000);
                                } else if ($angka < 1000000000) {
                                    $terbilang = terbilang_rupiah(floor($angka / 1000000)) . " Juta" . terbilang_rupiah($angka % 1000000);
                                } else if ($angka < 1000000000000) {
                                    $terbilang = terbilang_rupiah(floor($angka / 1000000000)) . " Milyar" . terbilang_rupiah(fmod($angka, 1000000000));
                                }
                                return $terbilang;
                            }
                        }
                    @endphp
                    Terbilang: {{ trim(terbilang_rupiah($payroll->take_home_pay)) }} Rupiah
                </div>
            </td>
        </tr>
    </table>

    <!-- Signatures -->
    <table class="signatures-table">
        <tr>
            <td>
                <div style="font-size: 10px; color: #757682; font-weight: bold;">PENERIMA JASA / KARYAWAN</div>
                <div class="sig-line">{{ $payroll->employee?->name }}</div>
                <div class="sig-role">NIK. {{ $payroll->employee?->nik }}</div>
            </td>
            <td>
                <div style="font-size: 10px; color: #757682; font-weight: bold;">PT SURYA KOMPONEN NUSANTARA</div>
                <div class="sig-line">Finance Department</div>
                <div class="sig-role">Kunci Digital Sistem</div>
            </td>
        </tr>
    </table>

</body>
</html>
