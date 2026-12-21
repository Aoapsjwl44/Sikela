<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanKeuanganExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return ['No', 'Kode Transaksi', 'Tanggal', 'Keterangan', 'Nominal (Rp)'];
    }

    public function map($row): array
    {
        $this->no++;

        return [
            $this->no,
            $row->kode_transaksi ?? '-',
            optional(\Carbon\Carbon::parse($row->tanggal_transaksi))->format('d/m/Y'),
            $row->keterangan ?? '-',
            (float) ($row->nominal ?? 0),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}