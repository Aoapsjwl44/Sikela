<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanSiswaExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return ['No', 'Nama', 'NIS', 'NISN', 'Kelas', 'Tingkat', 'Tahun Ajaran', 'Status', 'Jenis Kelamin', 'Tahun Masuk', 'Nama Wali', 'No HP Wali'];
    }

    public function map($siswa): array
    {
        $this->no++;

        return [
            $this->no,
            $siswa->nama_lengkap,
            $siswa->NIS,
            $siswa->NISN,
            $siswa->kelas->nama_kelas ?? '-',
            $siswa->tingkat->nama_tingkat ?? '-',
            $siswa->tahunAjaran->tahun ?? '-',
            $siswa->status,
            $siswa->jenis_kelamin,
            $siswa->tahun_masuk,
            $siswa->nama_wali,
            $siswa->no_hp_wali ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
