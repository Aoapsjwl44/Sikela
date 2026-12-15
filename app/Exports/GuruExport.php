<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(private Builder $query)
    {
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return ['No', 'NIP', 'Nama Guru', 'Jenis Kelamin', 'No. HP', 'Alamat', 'Status'];
    }

    private int $no = 0;

    public function map($guru): array
    {
        $this->no++;

        return [
            $this->no,
            $guru->nip ?? '-',
            $guru->nama ?? '-',
            $guru->jk ?? $guru->jenis_kelamin ?? '-',
            $guru->telepon ?? $guru->telp ?? $guru->no_hp ?? '-',
            $guru->alamat ?? '-',
            $guru->status ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
