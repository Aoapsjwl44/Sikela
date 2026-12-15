<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiSppExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
            'Kode Transaksi',
            'Tanggal Bayar',
            'Nama Siswa',
            'NIS',
            'Kelas',
            'Bulan',
            'Tahun Ajaran',
            'Nominal Bayar (Rp)',
            'Metode Pembayaran',
            'Status',
            'Petugas',
            'Catatan',
        ];
    }

    private int $no = 0;

    public function map($transaksi): array
    {
        $this->no++;

        $status = match ($transaksi->status ?? 'lunas') {
            'lunas' => 'Lunas',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'ditolak' => 'Ditolak',
            default => ucfirst(str_replace('_', ' ', (string) $transaksi->status)),
        };

        return [
            $no,
            $transaksi->kode_transaksi ?? '-',
            optional($transaksi->tanggal_bayar)->format('d/m/Y H:i') ?? '-',
            $transaksi->siswa->nama_lengkap ?? '-',
            $transaksi->siswa->NIS ?? '-',
            $transaksi->siswa->kelas->nama_kelas ?? '-',
            $transaksi->bulan_saat_bayar ?? '-',
            $transaksi->tahunAjaran->tahun ?? '-',
            (float) $transaksi->nominal_bayar,
            $transaksi->metode_pembayaran ?? '-',
            $status,
            $transaksi->petugas->name ?? '-',
            $transaksi->catatan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
