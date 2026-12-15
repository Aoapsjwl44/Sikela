<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SiswaExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return [
            'No',
            'NISN',
            'NIS',
            'Nama Lengkap',
            'Username',
            'Jenis Kelamin',
            'Kelas',
            'Tingkat',
            'Tahun Ajaran',
            'Tahun Masuk',
            'Nama Wali',
            'No HP Wali',
            'Status',
            'Kategori Keringanan',
        ];
    }

    private int $no = 0;

    public function map($siswa): array
    {
        $this->no++;

        return [
            $this->no,
            $siswa->NISN,
            $siswa->NIS,
            $siswa->nama_lengkap,
            $siswa->username,
            $siswa->jenis_kelamin,
            $siswa->kelas->nama_kelas ?? '-',
            $siswa->tingkat->nama_tingkat ?? '-',
            $siswa->tahunAjaran->tahun ?? '-',
            $siswa->tahun_masuk,
            $siswa->nama_wali,
            $siswa->no_hp_wali ?? '-',
            $siswa->status,
            $siswa->kategori_keringanan ?? 'Reguler',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
