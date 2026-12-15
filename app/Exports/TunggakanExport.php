<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TunggakanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $no = 0;

    public function __construct(private Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return ['No', 'Nama Siswa', 'NIS', 'Kelas', 'Tingkat', 'Tahun Ajaran', 'Bulan', 'Nominal (Rp)', 'Status'];
    }

    public function map($row): array
    {
        $this->no++;

        return [
            $this->no,
            $row['nama'] ?? '-',
            $row['nis'] ?? '-',
            $row['kelas'] ?? '-',
            $row['tingkat'] ?? '-',
            $row['tahun_ajaran'] ?? '-',
            ucfirst((string) ($row['bulan'] ?? '-')),
            (float) ($row['nominal'] ?? 0),
            $row['status'] ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
