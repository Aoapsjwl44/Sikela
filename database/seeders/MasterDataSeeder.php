<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\TarifSpp;
use App\Models\TingkatKelas;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjarans = $this->seedTahunAjaran();
        $this->seedTingkatKelas();
        $this->seedJurusanDanKelas($tahunAjarans['aktif'], $tahunAjarans['sebelumnya'] ?? null);
        $this->seedGuru();
    }

    /**
     * @return array{aktif:TahunAjaran,depan:TahunAjaran,sebelumnya:TahunAjaran}
     */
    private function seedTahunAjaran(): array
    {
        // Data simulasi mencakup 2025/2026 (sebelumnya) dan 2026/2027 (aktif).
        $sebelumnya = TahunAjaran::updateOrCreate(
            ['tahun' => '2025/2026'],
            [
                'is_active' => false,
                'tanggal_mulai' => '2025-07-14',
                'tanggal_selesai' => '2026-06-30',
            ]
        );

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

        return ['aktif' => $aktif, 'depan' => $depan, 'sebelumnya' => $sebelumnya];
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

    private function seedJurusanDanKelas(TahunAjaran $tahunAktif, ?TahunAjaran $tahunSebelumnya = null): void
    {
        $jurusanMap = [
            ['kode_jurusan' => 'PPLG', 'nama_jurusan' => 'Pengembangan Perangkat Lunak dan Gim'],
            ['kode_jurusan' => 'TJKT', 'nama_jurusan' => 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['kode_jurusan' => 'DKV',  'nama_jurusan' => 'Desain Komunikasi Visual'],
            ['kode_jurusan' => 'AKL',  'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga'],
            ['kode_jurusan' => 'MPLB', 'nama_jurusan' => 'Manajemen Perkantoran dan Layanan Bisnis'],
            ['kode_jurusan' => 'TO',   'nama_jurusan' => 'Teknik Otomotif'],
        ];

        $hasJurusanTable = \Illuminate\Support\Facades\Schema::hasTable('jurusans');
        $hasJurusanId = \Illuminate\Support\Facades\Schema::hasColumn('kelas', 'jurusan_id');
        $hasTarifSpp = \Illuminate\Support\Facades\Schema::hasTable('tarif_spp');

        $jurusans = collect();
        foreach ($jurusanMap as $row) {
            if ($hasJurusanTable) {
                $jurusans[$row['kode_jurusan']] = Jurusan::updateOrCreate(
                    ['kode_jurusan' => $row['kode_jurusan']],
                    ['nama_jurusan' => $row['nama_jurusan']]
                );
            } else {
                $jurusans[$row['kode_jurusan']] = (object) ['id' => null, 'kode_jurusan' => $row['kode_jurusan'], 'nama_jurusan' => $row['nama_jurusan']];
            }
        }

        $tingkatList = ['X', 'XI', 'XII'];

        // Nominal SPP tahunan per tingkat berdasarkan jurusan (bukan per rombel).
        $nominalByTingkat = [
            'X' => ['default' => 2000000, 'PPLG' => 2700000],
            'XI' => ['default' => 3000000, 'PPLG' => 3700000],
            'XII' => ['default' => 4000000, 'PPLG' => 4700000],
        ];

        $targetTahunAjarans = array_values(array_filter([$tahunSebelumnya, $tahunAktif]));
        foreach ($targetTahunAjarans as $tahunAjaran) {
            $canonicalKeys = [];

            foreach ($tingkatList as $tingkat) {
                foreach ($jurusans as $kode => $jurusan) {
                    $nominalMap = $nominalByTingkat[$tingkat] ?? ['default' => 0];
                    $nominal = (float) ($nominalMap[$kode] ?? $nominalMap['default'] ?? 0);

                    // Simpan tarif per tingkat + jurusan (acuan utama).
                    if ($hasTarifSpp && $jurusan->id) {
                        TarifSpp::updateOrCreate(
                            [
                                'tahun_ajaran_id' => $tahunAjaran->id,
                                'tingkat_kelas' => $tingkat,
                                'jurusan_id' => $jurusan->id,
                            ],
                            ['nominal' => $nominal]
                        );
                    }

                    // Dua rombel per jurusan per tingkat.
                    foreach ([1, 2] as $rombel) {
                        $namaKelas = $kode . ' ' . $rombel;

                        $kelas = Kelas::where('nama_kelas', $namaKelas)
                            ->where('tingkat_kelas', $tingkat)
                            ->where('tahun_ajaran_id', $tahunAjaran->id)
                            ->first();

                        // Migrasi dari data lama: "AKL" (tanpa nomor rombel) -> "AKL 1"
                        if (! $kelas && $rombel === 1) {
                            $legacy = Kelas::where('nama_kelas', $kode)
                                ->where('tingkat_kelas', $tingkat)
                                ->where(function ($q) use ($tahunAjaran) {
                                    $q->where('tahun_ajaran_id', $tahunAjaran->id)
                                        ->orWhere('tahun_ajaran', $tahunAjaran->tahun);
                                })
                                ->first();
                            if ($legacy && ! Kelas::where('id', '!=', $legacy->id)->where('nama_kelas', $namaKelas)->where('tingkat_kelas', $tingkat)->where('tahun_ajaran_id', $tahunAjaran->id)->exists()) {
                                $kelas = $legacy;
                            }
                        }

                        $payload = [
                            'nama_kelas' => $namaKelas,
                            'tingkat_kelas' => $tingkat,
                            'tahun_ajaran_id' => $tahunAjaran->id,
                            'tahun_ajaran' => $tahunAjaran->tahun,
                            'nominal' => $nominal, // disinkronkan dari tarif tingkat+jurusan
                            'status' => 'Aktif',
                        ];
                        if ($hasJurusanId) {
                            $payload['jurusan_id'] = $jurusan->id;
                        }

                        if ($kelas) {
                            $kelas->fill($payload)->save();
                        } else {
                            $kelas = Kelas::create($payload);
                        }

                        $canonicalKeys[] = $kelas->id;
                    }
                }
            }

            // Rapikan duplikat lama (nama lama tanpa rombel / format lama) jika record kanonik sudah ada.
            $legacy = Kelas::query()
                ->where(function ($q) use ($tahunAjaran) {
                    $q->where('tahun_ajaran_id', $tahunAjaran->id)
                        ->orWhere('tahun_ajaran', $tahunAjaran->tahun);
                })
                ->whereNotIn('id', $canonicalKeys)
                ->get();

            foreach ($legacy as $row) {
                $name = trim((string) $row->nama_kelas);
                $stripped = preg_replace('/^(XII|XI|X)\s+/i', '', $name);
                $kode = strtoupper(trim($stripped));
                // Jika nama lama persis kode jurusan (mis. "AKL"), sudah dimigrasikan ke "AKL 1".
                $hasCanonical = Kelas::query()
                    ->whereIn('id', $canonicalKeys)
                    ->where('tingkat_kelas', $row->tingkat_kelas)
                    ->where(function ($q) use ($kode) {
                        $q->where('nama_kelas', $kode . ' 1')->orWhere('nama_kelas', $kode . ' 2');
                    })
                    ->exists();

                if ($hasCanonical && ! $row->siswa()->exists() && ! $row->riwayatKelas()->exists()) {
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
                'alamat' => 'Jl. Adi Sucipta No. 19, Cianjur',
            ],
            [
                'nip' => '199201252017012010',
                'nama' => 'Lia Marlina, S.E.',
                'jk' => 'Perempuan',
                'telepon' => '081234567810',
                'tempat_Lahir' => 'Cianjur',
                'tgl_lhr' => '1992-01-25',
                'status' => 'Aktif',
                'alamat' => 'Jl. Pangeran Hidayatullah No. 44, Cianjur',
            ],
        ];
    }
}
