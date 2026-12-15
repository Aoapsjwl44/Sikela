<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KontakPesanExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $no = 0;

    public function __construct(private Builder $query)
    {
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Nama', 'Email', 'No. Telepon/WA', 'Subjek', 'Status', 'Pesan'];
    }

    public function map($item): array
    {
        $this->no++;

        $status = match ($item->status) {
            'baru' => 'Baru',
            'dibaca' => 'Sudah Dibaca',
            'ditindaklanjuti' => 'Ditindaklanjuti',
            'diarsipkan' => 'Diarsipkan',
            default => ucfirst((string) $item->status),
        };

        return [
            $this->no,
            optional($item->created_at)->format('d/m/Y H:i') ?? '-',
            $item->name ?? '-',
            $item->email ?? '-',
            $item->phone ?? '-',
            $item->subject ?? '-',
            $status,
            $item->message ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
