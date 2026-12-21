<?php

namespace App\Services\PetugasKeuangan;

use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use Illuminate\Support\Collection;

class TagihanSppService
{
    public function tahunAjaranSebelumnya(TahunAjaran $tahunAjaranAktif): ?TahunAjaran
    {
        $tahunMulaiAktif = $this->tahunMulai($tahunAjaranAktif->tahun);

        if ($tahunMulaiAktif === null) {
            return null;
        }

        return TahunAjaran::query()
            ->where('id', '!=', $tahunAjaranAktif->id)
            ->get()
            ->filter(function (TahunAjaran $tahunAjaran) use ($tahunMulaiAktif) {
                $tahunMulai = $this->tahunMulai($tahunAjaran->tahun);

                return $tahunMulai !== null && $tahunMulai < $tahunMulaiAktif;
            })
            ->sortByDesc(fn (TahunAjaran $tahunAjaran) => $this->tahunMulai($tahunAjaran->tahun))
            ->first();
    }

    public function untukTingkat(TingkatKelas $tingkat, TahunAjaran $tahunAjaran): Collection
    {
        $nominalSppPerTingkat = TingkatKelas::query()
            ->pluck('nominal_spp', 'nama_tingkat');
        $siswas = Siswa::query()
            ->with([
                'kelas',
                'tingkat',
                'transaksiSpp' => fn ($query) => $query
                    ->where('tahun_ajaran_id', $tahunAjaran->id),
            ])
            ->forGrade($tingkat->nama_tingkat)
            ->when($tahunAjaran->is_active, fn ($query) => $query->where('status', 'Aktif'))
            ->orderBy('nama_lengkap')
            ->get();

        return $siswas
            ->filter(fn (Siswa $siswa) => $tahunAjaran->is_active || $siswa->transaksiSpp->isNotEmpty())
            ->map(function (Siswa $siswa) use ($nominalSppPerTingkat) {
                $transaksi = $siswa->transaksiSpp;
                $tingkatSaatTransaksi = $transaksi
                    ->pluck('tingkat_saat_bayar')
                    ->filter()
                    ->countBy()
                    ->sortDesc()
                    ->keys()
                    ->first();
                $tagihan = (float) (
                    $nominalSppPerTingkat->get($tingkatSaatTransaksi)
                    ?? $siswa->tingkat?->nominal_spp
                    ?? 0
                );
                $pembayaranTerverifikasi = $transaksi->filter(
                    fn ($item) => $item->status === null
                        || in_array(mb_strtolower($item->status), ['lunas', 'sebagian', 'terverifikasi'], true)
                );
                $dibayar = (float) $pembayaranTerverifikasi->sum('nominal_bayar');
                $sisa = max(0, $tagihan - $dibayar);

                return [
                    'siswa_id' => $siswa->id,
                    'kelas_id' => $siswa->kelas_id,
                    'nis' => $siswa->NIS,
                    'nama' => $siswa->nama_lengkap,
                    'kelas' => $siswa->kelas?->nama_kelas ?? '-',
                    'tingkat_tagihan' => $tingkatSaatTransaksi ?: ($siswa->tingkat?->nama_tingkat ?? '-'),
                    'tagihan' => $tagihan,
                    'dibayar' => $dibayar,
                    'sisa' => $sisa,
                    'status' => $sisa <= 0
                        ? 'Lunas'
                        : ($dibayar > 0 ? 'Sebagian' : 'Belum Lunas'),
                    'jumlah_transaksi' => $transaksi->count(),
                    'transaksi' => $transaksi
                        ->sortBy('tanggal_bayar')
                        ->map(fn ($item) => [
                            'bulan' => ucfirst($item->bulan_saat_bayar),
                            'tanggal' => $item->tanggal_bayar?->format('d M Y') ?? '-',
                            'jumlah' => (float) $item->nominal_bayar,
                            'status' => $item->status ?? 'lunas',
                        ])
                        ->values(),
                ];
            })
            ->values();
    }

    private function tahunMulai(string $tahunAjaran): ?int
    {
        return preg_match('/\d{4}/', $tahunAjaran, $matches) === 1
            ? (int) $matches[0]
            : null;
    }
}
