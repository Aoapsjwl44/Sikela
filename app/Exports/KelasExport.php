<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KelasExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return ['No', 'Nama Kelas', 'Tingkat', 'Tahun Ajaran', 'Jumlah Siswa', 'Status'];
    }

    private int $no = 0;

    public function map($kelas): array
    {
        $this->no++;

        return [
            $this->no,
            $kelas->nama_kelas,
            $kelas->tingkat_kelas,
            $kelas->tahunAjaran->tahun ?? ($kelas->tahun_ajaran ?? '-'),
            $kelas->siswa_count ?? $kelas->siswa()->count(),
            $kelas->status ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
