<?php

namespace App\Exports;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        return Attendance::with(['employee.department', 'workLocation'])
            ->when($this->request->filled('date'), fn ($query) => $query->whereDate('attendance_date', $this->request->input('date')))
            ->when($this->request->filled('status'), fn ($query) => $query->where('status', $this->request->input('status')))
            ->latest('attendance_date')
            ->get();
    }

    public function map($attendance): array
    {
        return [
            optional($attendance->attendance_date)->format('Y-m-d'),
            $attendance->employee?->nik,
            $attendance->employee?->name,
            $attendance->employee?->department?->name,
            optional($attendance->check_in_at)->format('H:i'),
            optional($attendance->check_out_at)->format('H:i'),
            $attendance->workLocation?->name ?? $attendance->location_name ?? '-',
            $attendance->face_similarity,
            str_replace('_', ' ', strtoupper($attendance->status)),
        ];
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'NIK',
            'Nama',
            'Departemen',
            'Check In',
            'Check Out',
            'Lokasi',
            'Similarity (%)',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
