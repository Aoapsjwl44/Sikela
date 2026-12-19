<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjarans = $this->seedTahunAjaran();
        $this->seedTingkatKelas();
        $this->seedKelas($tahunAjarans['aktif']);
        $this->seedGuru();
    }

    /**
     * @return array{aktif:TahunAjaran,depan:TahunAjaran}
     */
    private function seedTahunAjaran(): array
    {
        // Tahun ajaran aplikasi dimulai dari 2026/2027 (tanpa data tahun ke belakang).
        $aktif = TahunAjaran::updateOrCreate(
            ['tahun' => '2026/2027'],
            [
                'is_active' => true,
                'tanggal_mulai' => '2026-07-13',
                'tanggal_selesai' => '2027-06-30',
            ]
        );

        $depan = TahunAjaran::updateOrCreate(
            ['tahun' => '2027/2028'],
            [
                'is_active' => false,
                'tanggal_mulai' => '2027-07-12',
                'tanggal_selesai' => '2028-06-30',
            ]
        );

        // Pastikan hanya satu yang aktif.
        TahunAjaran::where('id', '!=', $aktif->id)->update(['is_active' => false]);
        $aktif->update(['is_active' => true]);

        return ['aktif' => $aktif, 'depan' => $depan];
    }

    private function seedTingkatKelas(): void
    {
        foreach (['X', 'XI', 'XII'] as $namaTingkat) {
            TingkatKelas::updateOrCreate(['nama_tingkat' => $namaTingkat], []);
        }

        // Bersihkan data tingkat tidak kanonik (sisa dummy/duplikat) yang tidak dipakai siswa.
        TingkatKelas::query()
            ->whereNotIn('nama_tingkat', ['X', 'XI', 'XII'])
            ->get()
            ->each(function (TingkatKelas $tingkat): void {
                if (! $tingkat->siswa()->exists()) {
                    $tingkat->delete();
                }
            });
    }

    private function seedKelas(TahunAjaran $tahunAktif): void
    {
        // 6 jurusan per tingkat (X, XI, XII). Nama kelas = nama jurusan (tanpa awalan tingkat/rombel).
        $jurusan = ['PPLG', 'TJKT', 'DKV', 'AKL', 'MPLB', 'BDP'];
        $tingkatList = ['X', 'XI', 'XII'];

        $kelasData = [];
        foreach ($tingkatList as $tingkat) {
            foreach ($jurusan as $namaJurusan) {
                $kelasData[] = ['nama_kelas' => $namaJurusan, 'tingkat_kelas' => $tingkat];
            }
        }

        // Nominal SPP tahunan per kelas: dalam 1 tingkat, 5 jurusan sama dan 1 jurusan berbeda.
        // Contoh: X = 2.000.000 (5 jurusan) dan PPLG = 2.700.000 (1 jurusan berbeda).
        $nominalByTingkat = [
            'X' => ['default' => 2000000, 'PPLG' => 2700000],
            'XI' => ['default' => 3000000, 'PPLG' => 3700000],
            'XII' => ['default' => 4000000, 'PPLG' => 4700000],
        ];

        // Kelas lengkap untuk tahun ajaran aktif awal (X, XI, XII). Tahun ke depan disiapkan saat aktivasi/promosi.
        foreach ([$tahunAktif] as $tahunAjaran) {
            $canonicalKeys = [];
            foreach ($kelasData as $row) {
                $oldName = trim($row['tingkat_kelas'] . ' ' . $row['nama_kelas']);
                $newName = $row['nama_kelas'];

                $kelas = Kelas::where('nama_kelas', $oldName)
                    ->where('tahun_ajaran_id', $tahunAjaran->id)
                    ->first();

                if (! $kelas) {
                    $kelas = Kelas::where('nama_kelas', $newName)
                        ->where('tingkat_kelas', $row['tingkat_kelas'])
                        ->where('tahun_ajaran_id', $tahunAjaran->id)
                        ->first();
                }

                // Fallback untuk data lama yang masih pakai kolom string tahun_ajaran.
                if (! $kelas) {
                    $kelas = Kelas::where('nama_kelas', $newName)
                        ->where('tingkat_kelas', $row['tingkat_kelas'])
                        ->where('tahun_ajaran', $tahunAjaran->tahun)
                        ->first();
                }

                $nominalMap = $nominalByTingkat[$row['tingkat_kelas']] ?? ['default' => 0];
                $nominal = (float) ($nominalMap[$newName] ?? $nominalMap['default'] ?? 0);

                $payload = [
                    'nama_kelas' => $newName,
                    'tingkat_kelas' => $row['tingkat_kelas'],
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'tahun_ajaran' => $tahunAjaran->tahun,
                    'nominal' => $nominal,
                    'status' => 'Aktif',
                ];

                if ($kelas) {
                    $kelas->fill($payload)->save();
                } else {
                    $kelas = Kelas::create($payload);
                }

                $canonicalKeys[] = $kelas->id;
            }

            // Rapikan duplikat lama (nama berawalan tingkat) jika record kanonik sudah ada.
            $legacy = Kelas::query()
                ->where(function ($q) use ($tahunAjaran) {
                    $q->where('tahun_ajaran_id', $tahunAjaran->id)
                        ->orWhere('tahun_ajaran', $tahunAjaran->tahun);
                })
                ->whereNotIn('id', $canonicalKeys)
                ->get();

            foreach ($legacy as $row) {
                $stripped = preg_replace('/^(XII|XI|X)\s+/i', '', trim((string) $row->nama_kelas));
                $match = Kelas::query()
                    ->whereIn('id', $canonicalKeys)
                    ->where('nama_kelas', $stripped)
                    ->where('tingkat_kelas', $row->tingkat_kelas)
                    ->first();

                if ($match && ! $row->siswa()->exists() && ! $row->riwayatKelas()->exists()) {
                    $row->delete();
                }
            }
        }
    }

    private function seedGuru(): void
    {
        foreach ($this->guruRecords() as $guru) {
            Guru::updateOrCreate(['nip' => $guru['nip']], $guru);
        }
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function guruRecords(): array
    {
        return [
            [
                'nip' => '198501012010011001',
                'nama' => 'Ahmad Fauzi, S.Pd.',
                'jk' => 'Laki-laki',
                'telepon' => '081234567801',
                'tempat_Lahir' => 'Cianjur',
                'tgl_lhr' => '1985-01-01',
                'status' => 'Aktif',
                'alamat' => 'Jl. Raya Sukaluyu No. 12, Cianjur',
            ],
            [
                'nip' => '198703152011012002',
                'nama' => 'Siti Nurhaliza, S.Kom.',
                'jk' => 'Perempuan',
                'telepon' => '081234567802',
                'tempat_Lahir' => 'Bandung',
                'tgl_lhr' => '1987-03-15',
                'status' => 'Aktif',
                'alamat' => 'Jl. Pasirhayam No. 8, Cianjur',
            ],
            [
                'nip' => '199002202015011003',
                'nama' => 'Budi Santoso, S.Pd.',
                'jk' => 'Laki-laki',
                'telepon' => '081234567803',
                'tempat_Lahir' => 'Sukabumi',
                'tgl_lhr' => '1990-02-20',
                'status' => 'Aktif',
                'alamat' => 'Jl. Dr. Muwardi No. 5, Cianjur',
            ],
            [
                'nip' => '198912052014012004',
                'nama' => 'Rina Agustina, S.Pd.',
                'jk' => 'Perempuan',
                'telepon' => '081234567804',
                'tempat_Lahir' => 'Cianjur',
                'tgl_lhr' => '1989-12-05',
                'status' => 'Aktif',
                'alamat' => 'Jl. Perintis Kemerdekaan No. 21, Cianjur',
            ],
            [
                'nip' => '199304182018011005',
                'nama' => 'Deni Kurniawan, S.Kom.',
                'jk' => 'Laki-laki',
                'telepon' => '081234567805',
                'tempat_Lahir' => 'Bogor',
                'tgl_lhr' => '1993-04-18',
                'status' => 'Aktif',
                'alamat' => 'Jl. KH. Abdullah Bin Nuh No. 14, Cianjur',
            ],
            [
                'nip' => '199106112019032006',
                'nama' => 'Maya Fitriyani, S.Pd.',
                'jk' => 'Perempuan',
                'telepon' => '081234567806',
                'tempat_Lahir' => 'Cianjur',
                'tgl_lhr' => '1991-06-11',
                'status' => 'Aktif',
                'alamat' => 'Jl. Arif Rahman Hakim No. 30, Cianjur',
            ],
            [
                'nip' => '198811282013011007',
                'nama' => 'Rizal Hamdani, S.T.',
                'jk' => 'Laki-laki',
                'telepon' => '081234567807',
                'tempat_Lahir' => 'Garut',
                'tgl_lhr' => '1988-11-28',
                'status' => 'Aktif',
                'alamat' => 'Jl. Prof. Moch. Yamin No. 7, Cianjur',
            ],
            [
                'nip' => '199507092020012008',
                'nama' => 'Nisa Rahmawati, S.Kom.',
                'jk' => 'Perempuan',
                'telepon' => '081234567808',
                'tempat_Lahir' => 'Cianjur',
                'tgl_lhr' => '1995-07-09',
                'status' => 'Aktif',
                'alamat' => 'Jl. Siliwangi No. 3, Cianjur',
            ],
            [
                'nip' => '198608172012011009',
                'nama' => 'Hendra Saputra, M.Pd.',
                'jk' => 'Laki-laki',
                'telepon' => '081234567809',
                'tempat_Lahir' => 'Tasikmalaya',
                'tgl_lhr' => '1986-08-17',
                'status' => 'Aktif',
                'alamat' => 'Jl. Adi Sucipto No. 18, Cianjur',
            ],
            [
                'nip' => '199201302022032010',
                'nama' => 'Lia Marliani, S.Pd.',
                'jk' => 'Perempuan',
                'telepon' => '081234567810',
                'tempat_Lahir' => 'Bandung',
                'tgl_lhr' => '1992-01-30',
                'status' => 'Aktif',
                'alamat' => 'Jl. Barisan Banteng No. 9, Cianjur',
            ],
        ];
    }
}
