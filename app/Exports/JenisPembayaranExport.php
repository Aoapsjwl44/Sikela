<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JenisPembayaranExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return ['No', 'Tingkat', 'Jurusan', 'Rombel', 'Tahun Ajaran', 'Jenis Pembayaran', 'Nominal SPP Tahunan (Rp)', 'Jumlah Siswa Aktif', 'Keterangan'];
    }

    public function map($row): array
    {
        $this->no++;

        $rombel = is_array($row->rombel_list ?? null) ? implode(', ', $row->rombel_list) : ($row->nama_kelas ?? '-');

        return [
            $this->no,
            $row->tingkat_kelas ?? '-',
            $row->jurusan_kode ?? $row->nama_kelas ?? '-',
            $rombel,
            $row->tahun_ajaran ?? '-',
            'SPP Tahunan',
            (float) ($row->nominal ?? 0),
            (int) ($row->siswa_aktif_count ?? 0),
            $row->keterangan ?? ('Tarif SPP tahunan tingkat ' . ($row->tingkat_kelas ?? '-') . ' jurusan ' . ($row->jurusan_kode ?? '-')),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
