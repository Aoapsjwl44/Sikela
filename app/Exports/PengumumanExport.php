<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PengumumanExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return ['No', 'Judul', 'Kategori', 'Prioritas', 'Target Audiens', 'Status', 'Tanggal Terbit', 'Tanggal Berakhir', 'Dibuat Oleh'];
    }

    public function map($item): array
    {
        $this->no++;

        return [
            $this->no,
            $item->judul,
            $item->kategori ?? '-',
            $item->prioritas ?? '-',
            $item->target_audiens ?? '-',
            $item->status ?? '-',
            optional($item->tanggal_terbit)->format('d/m/Y H:i') ?? '-',
            optional($item->tanggal_berakhir)->format('d/m/Y H:i') ?? '-',
            $item->creator->name ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
