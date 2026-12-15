<?php

namespace App\Exports;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ActivityLogExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    public function __construct(private Builder $query)
    {
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return ['No', 'Waktu', 'Pengguna', 'Email', 'Kategori', 'Aksi', 'Deskripsi', 'IP Address'];
    }

    public function map($activity): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $activity->created_at?->format('d/m/Y H:i:s') ?? '-',
            $activity->user?->name ?? 'Sistem',
            $activity->user?->email ?? '-',
            $activity->categoryLabel(),
            $activity->actionLabel(),
            $activity->description ?? '-',
            $activity->ip_address ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
