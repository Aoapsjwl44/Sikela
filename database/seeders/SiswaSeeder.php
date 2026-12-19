<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAktif = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::orderByDesc('id')->first();

        $kelasList = Kelas::when($tahunAktif, fn ($q) => $q->where('tahun_ajaran_id', $tahunAktif->id))
            ->orderBy('tingkat_kelas')->orderBy('nama_kelas')->get();
        if ($kelasList->isEmpty()) {
            $kelasList = Kelas::orderBy('tingkat_kelas')->orderBy('nama_kelas')->get();
        }
        $tingkatList = TingkatKelas::all();

        if ($kelasList->isEmpty() || $tingkatList->isEmpty()) {
            return; // MasterDataSeeder harus dijalankan lebih dulu.
        }

        $canonicalNisns = collect(SiswaAccountSeeder::studentRecords())->pluck('nisn')->all();

        DB::transaction(function () use ($kelasList, $tingkatList, $tahunAktif, $canonicalNisns): void {
            foreach (SiswaAccountSeeder::studentRecords() as $index => $student) {
                $kelas = $this->resolveKelas($kelasList, $student);
                if (! $kelas) {
                    continue;
                }

                $tingkat = $this->resolveTingkat($tingkatList, $kelas);
                $akunSiswa = User::where('username', $student['nisn'])
                    ->where('role', 'siswa')
                    ->first();

                $payload = $this->buildPayload($student, $index, $kelas, $tingkat, $tahunAktif, $akunSiswa);
                $siswa = $this->upsertSiswa($student, $payload);

                $this->seedRiwayat($siswa, $kelas, $tingkat, $tahunAktif);
            }

            $this->pruneStaleSeededSiswa($canonicalNisns);
        });
    }

    private function seedRiwayat(Siswa $siswa, Kelas $kelasAktif, ?TingkatKelas $tingkatAktif, ?TahunAjaran $tahunAktif): void
    {
        if (! $tahunAktif) {
            return;
        }

        // Riwayat penempatan tahun ajaran aktif awal (2026/2027).
        RiwayatKelas::updateOrCreate(
            ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $tahunAktif->id],
            [
                'kelas_asal_id' => $kelasAktif->id,
                'kelas_tujuan_id' => $kelasAktif->id,
                'tingkat_id' => $tingkatAktif?->id ?? $siswa->tingkat_id,
                'jenis' => 'pindah_kelas',
                'status_akhir' => $siswa->status,
                'keterangan' => 'Penempatan aktif tahun ajaran ' . $tahunAktif->tahun . '.',
                'tanggal_proses' => $tahunAktif->tanggal_mulai?->toDateString() ?? now()->toDateString(),
            ]
        );
    }

    private function resolveTingkatIdForClassName($tingkatCandidates, string $kelasName): ?int
    {
        if ($tingkatCandidates->isEmpty()) {
            return null;
        }

        return (int) $tingkatCandidates->first()->id;
    }

    /**
     * @param  array<string, string>  $student
     * @param  array<string, mixed>  $payload
     */
    private function upsertSiswa(array $student, array $payload): Siswa
    {
        $byNis = Siswa::withTrashed()->where('NIS', $student['nis'])->first();
        $byNisn = Siswa::withTrashed()->where('NISN', $student['nisn'])->first();

        $record = $byNis ?: $byNisn;

        // Jika ada dua baris berbeda yang bentrok NIS/NISN (sisa seeder lama), gabungkan ke satu baris.
        if ($byNis && $byNisn && $byNis->id !== $byNisn->id) {
            $byNisn->forceDelete();
            $record = $byNis;
        }

        if ($record) {
            if (method_exists($record, 'trashed') && $record->trashed()) {
                $record->restore();
            }
            $record->fill($payload);
            $record->save();

            return $record;
        }

        return Siswa::create($payload + ['NISN' => $student['nisn']]);
    }

    /**
     * Hapus data siswa sisa seeder lama yang tidak ada di daftar kanonik seeder.
     *
     * @param  array<int, string>  $canonicalNisns
     */
    private function pruneStaleSeededSiswa(array $canonicalNisns): void
    {
        $stale = Siswa::withTrashed()
            ->whereNotIn('NISN', $canonicalNisns)
            ->where(function ($query): void {
                $query->where('NISN', 'like', '00700000%') // pola NISN seeder lama
                    ->orWhere('username', 'like', '00700000%')
                    ->orWhere('NISN', 'like', '00710010%')   // pola kanonik lama/bergeser
                    ->orWhere('NISN', 'like', '00610010%')
                    ->orWhere('NISN', 'like', '00510010%')
                    ->orWhere('NISN', 'like', '008%')        // pola seeder kanonik 200 siswa
                    ->orWhere('username', 'like', '008%')
                    ->orWhere(function ($legacy): void {
                        $legacy->where('NIS', 'like', '2025%')
                            ->whereRaw('LENGTH(NISN) = 10');
                    })
                    ->orWhere(function ($legacy): void {
                        $legacy->where('NIS', 'like', '2026%')
                            ->whereRaw('LENGTH(NISN) = 10');
                    });
            })
            ->get();

        foreach ($stale as $row) {
            // Bersihkan relasi data dummy lama agar forceDelete tidak gagal karena FK.
            \App\Models\TransaksiSpp::where('siswa_id', $row->id)->delete();
            \App\Models\RiwayatKelas::where('siswa_id', $row->id)->delete();
            \App\Models\TunggakanSiswa::where('nisn_siswa', $row->NISN)->delete();

            // Hapus permanen baris dummy lama agar tidak bentrok unique dengan data kanonik.
            $row->forceDelete();
        }
    }

    /**
     * @param  array<string, string>  $student
     * @return array<string, mixed>
     */
    private function buildPayload(array $student, int $index, Kelas $kelas, ?TingkatKelas $tingkat, ?TahunAjaran $tahunAjaran, ?User $akunSiswa): array
    {
        $payload = [
            'user_id' => $akunSiswa?->id,
            'tingkat_id' => $tingkat?->id,
            'username' => $student['nisn'],
            'nama_lengkap' => $student['nama'],
            'NIS' => $student['nis'],
            'NISN' => $student['nisn'],
            'jenis_kelamin' => $student['jk'],
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $tahunAjaran?->id,
            'tahun_masuk' => (int) substr($student['nis'], 0, 4),
            'nama_wali' => $this->waliName($student['nama'], $index),
            'no_hp_wali' => $this->waliPhone($index + 1),
            'status' => $student['status'],
            'kategori_keringanan' => $index % 10 === 9 ? 'Beasiswa' : 'Reguler',
        ];

        if (Schema::hasColumn('siswa', 'tanggal_lahir')) {
            $payload['tanggal_lahir'] = $student['lahir'];
        }

        return $payload;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Kelas>  $kelasList
     * @param  array<string, string>  $student
     */
    private function resolveKelas($kelasList, array $student): ?Kelas
    {
        $namaKelas = trim((string) ($student['kelas'] ?? ''));
        $tingkat = strtoupper(trim((string) ($student['tingkat'] ?? '')));

        // Kompatibilitas format lama: "X PPLG 1"
        if ($tingkat === '' && preg_match('/^(XII|XI|X)\s+(.+)$/i', $namaKelas, $m)) {
            $tingkat = strtoupper($m[1]);
            $namaKelas = trim($m[2]);
        }

        if ($tingkat !== '') {
            $match = $kelasList->first(function (Kelas $kelas) use ($namaKelas, $tingkat): bool {
                return strtoupper(trim((string) $kelas->tingkat_kelas)) === $tingkat
                    && trim((string) $kelas->nama_kelas) === $namaKelas;
            });
            if ($match) {
                return $match;
            }
        }

        return $kelasList->first(function (Kelas $kelas) use ($namaKelas, $student): bool {
            $raw = trim((string) ($student['kelas'] ?? ''));
            return trim((string) $kelas->nama_kelas) === $namaKelas
                || trim((string) $kelas->nama_kelas) === $raw;
        });
    }

    private function resolveTingkat($tingkatList, Kelas $kelas): ?TingkatKelas
    {
        $level = strtoupper(trim((string) $kelas->tingkat_kelas));
        $candidates = $tingkatList->where('nama_tingkat', $level);
        if ($candidates->isEmpty()) {
            $candidates = $tingkatList->where('nama_tingkat', $kelas->tingkat_kelas);
        }
        if ($candidates->isEmpty()) {
            return $tingkatList->first();
        }

        return $candidates->first();
    }

    private function waliName(string $studentName, int $sequence): string
    {
        $male = [
            'Agus Santoso', 'Hendra Wijaya', 'Bambang Supriyadi', 'Dedi Kurniawan', 'Eko Prasetyo',
            'Fajar Hidayat', 'Gunawan Saputra', 'Heri Setiawan', 'Irwan Maulana', 'Joko Susanto',
            'Kurnia Ramadhan', 'Lukman Hakim', 'Mulyadi Pratama', 'Nanang Suryadi', 'Oki Firmansyah',
            'Purnomo Wibowo', 'Rahmat Hidayat', 'Samsul Arifin', 'Teguh Santoso', 'Ujang Permana',
            'Wawan Kurnia', 'Yusuf Maulana', 'Zainal Abidin', 'Andi Saputra', 'Rudi Hartono',
            'Doni Prasetya', 'Asep Saepudin', 'Cecep Mulyana', 'Hadi Nugroho', 'Imam Syafiq',
        ];
        $female = [
            'Siti Nurhayati', 'Dewi Lestari', 'Rina Marlina', 'Sri Wahyuni', 'Yuni Astuti',
            'Nia Kurniasih', 'Maya Sari', 'Lilis Suryani', 'Euis Kartika', 'Fitri Handayani',
            'Rahayu Susilawati', 'Wati Setiawati', 'Neni Rohaeni', 'Ani Suryani', 'Diah Permatasari',
            'Elis Nurlela', 'Hj. Neneng Hasanah', 'Iis Sumiati', 'Kartini Dewi', 'Lina Herlina',
            'Mimin Mintarsih', 'Nur Aisyah', 'Omah Romlah', 'Pipih Sopiah', 'Ratna Komala',
            'Sari Puspita', 'Tuti Alawiyah', 'Umi Kalsum', 'Vina Rosdiana', 'Yayah Rokayah',
        ];

        $parts = preg_split('/\s+/', trim($studentName)) ?: [];
        $lastName = count($parts) > 1 ? (string) end($parts) : '';
        $pool = ($sequence % 2 === 0) ? $male : $female;
        $name = $pool[$sequence % count($pool)];

        // Sesuaikan marga/ nama belakang agar terasa nyambung dengan siswa (tanpa pola "Orang Tua ...").
        if ($lastName !== '' && ! str_contains(mb_strtolower($name), mb_strtolower($lastName))) {
            $base = preg_split('/\s+/', trim($name)) ?: [$name];
            $name = $base[0] . ' ' . $lastName;
        }

        return $name;
    }

    private function waliPhone(int $sequence): string
    {
        return '08' . str_pad((string) (5200000000 + $sequence), 10, '0', STR_PAD_LEFT);
    }
}
