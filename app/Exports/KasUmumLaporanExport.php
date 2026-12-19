<?php

namespace App\Exports;

use Illuminate\Database\Query\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KasUmumLaporanExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Kode Transaksi',
            'Tipe Transaksi',
            'Keterangan',
            'Pemasukan (Rp)',
            'Pengeluaran (Rp)',
        ];
    }

    public function map($item): array
    {
        $isPemasukan = $item->tipe_transaksi !== 'pengeluaran';
        $isSpp = $item->sumber === 'spp';
        $nominal = (float) $item->nominal;
        $kodeTransaksi = $isSpp
            ? 'SPP-' . str_pad((string) $item->sumber_id, 5, '0', STR_PAD_LEFT)
            : ($item->kode_transaksi ?? $item->kode_transaki ?? '-');
        $keterangan = $isSpp
            ? 'SPP ' . ucfirst($item->bulan_spp) . ' - ' . ($item->nama_siswa ?: 'Siswa') . ($item->nis_siswa ? ' (NIS: ' . $item->nis_siswa . ')' : '') . ($item->keterangan ? ' - ' . $item->keterangan : '')
            : $item->keterangan;

        return [
            \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y'),
            $kodeTransaksi ?? '-',
            $item->tipe_transaksi === 'pengeluaran'
                ? 'Pengeluaran'
                : ($isSpp ? 'Pemasukan SPP' : 'Pemasukan Non-SPP'),
            $keterangan ?: '-',
            $isPemasukan ? $nominal : 0,
            $isPemasukan ? 0 : $nominal,
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}