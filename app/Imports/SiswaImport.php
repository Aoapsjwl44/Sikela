<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public int $importedCount = 0;

    /** @var array<int, string> */
    public array $errors = [];

    private function mapUserStatus(string $siswaStatus): string
    {
        return strtolower($siswaStatus) === 'aktif' ? 'aktif' : 'nonaktif';
    }

    private function makeUniqueEmail(string $name, string $nisn): string
    {
        $local = strtolower(trim((string) preg_replace('/[^a-z]+/', '.', strtolower($name)), '.'));
        $local = $local !== '' ? $local : 'siswa.sikela';

        $candidates = [$local];
        $parts = array_values(array_filter(explode('.', $local)));
        if (count($parts) >= 2) {
            $first = $parts[0];
            $last = $parts[count($parts) - 1];
            $candidates[] = $first . '.' . substr($last, 0, 1);
            $candidates[] = substr($first, 0, 1) . '.' . $last;
            $candidates[] = $last . '.' . $first;
            $candidates[] = $local . '.siswa';
        }

        foreach ($candidates as $candidate) {
            $candidate = trim((string) preg_replace('/[^a-z.]+/', '.', strtolower($candidate)), '.');
            if ($candidate === '') {
                continue;
            }
            $email = $candidate . '@gmail.com';
            if (! User::where('email', $email)->exists()) {
                return $email;
            }
        }

        // Fallback huruf-only deterministik (tanpa angka) bila nama bentrok.
        $suffix = '';
        foreach (str_split(md5($name . '|' . $nisn)) as $ch) {
            if (ctype_alpha($ch)) {
                $suffix .= $ch;
            }
            if (strlen($suffix) >= 5) {
                break;
            }
        }
        $suffix = $suffix !== '' ? $suffix : 'sikela';

        return $local . '.' . $suffix . '@gmail.com';
    }

    private function normalizeDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        // Excel serial date
        if (is_numeric($value)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Throwable $e) {
                // fall through
            }
        }

        $str = trim((string) $value);
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $format) {
            try {
                $dt = Carbon::createFromFormat($format, $str);
                if ($dt !== false && $dt->format($format) === $str) {
                    return $dt->format('Y-m-d');
                }
            } catch (\Throwable $e) {
                // try next
            }
        }

        try {
            return Carbon::parse($str)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            $this->errors[] = 'File kosong atau tidak memiliki baris data.';
            return;
        }

        $firstRowKeys = array_keys($rows->first()->toArray());
        $requiredHeaders = [
            'nisn',
            'nis',
            'nama_lengkap',
            'tanggal_lahir',
            'jenis_kelamin',
            'nama_kelas',
            'nama_tingkat',
            'tahun_masuk',
            'nama_wali',
            'status',
        ];
        $missing = array_values(array_diff($requiredHeaders, $firstRowKeys));

        if (! empty($missing)) {
            $this->errors[] = 'Header wajib tidak ditemukan: ' . implode(', ', $missing) . '. Gunakan template import yang disediakan.';
            return;
        }

        $validRows = [];
        $seenNisn = [];
        $seenNis = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2; // baris 1 = heading

            $tanggalLahir = $this->normalizeDate($row['tanggal_lahir'] ?? null);

            $data = [
                'NISN' => trim((string) ($row['nisn'] ?? '')),
                'NIS' => trim((string) ($row['nis'] ?? '')),
                'nama_lengkap' => trim((string) ($row['nama_lengkap'] ?? '')),
                'tanggal_lahir' => $tanggalLahir,
                'jenis_kelamin' => trim((string) ($row['jenis_kelamin'] ?? '')),
                'nama_kelas' => trim((string) ($row['nama_kelas'] ?? '')),
                'nama_tingkat' => trim((string) ($row['nama_tingkat'] ?? '')),
                'tahun_masuk' => trim((string) ($row['tahun_masuk'] ?? '')),
                'nama_wali' => trim((string) ($row['nama_wali'] ?? '')),
                'no_hp_wali' => trim((string) ($row['no_hp_wali'] ?? '')) ?: null,
                'status' => trim((string) ($row['status'] ?? '')),
                'kategori_keringanan' => trim((string) ($row['kategori_keringanan'] ?? '')) ?: 'Reguler',
            ];

            $validator = Validator::make($data, [
                'NISN' => ['required', 'digits:10'],
                'NIS' => ['required', 'string', 'max:50'],
                'nama_lengkap' => ['required', 'string', 'max:255'],
                'tanggal_lahir' => ['required', 'date'],
                'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
                'nama_kelas' => ['required', 'string', 'max:100'],
                'nama_tingkat' => ['required', 'string', 'max:50'],
                'tahun_masuk' => ['required', 'digits:4'],
                'nama_wali' => ['required', 'string', 'max:255'],
                'status' => ['required', 'in:Aktif,Nonaktif,Lulus,Pindah'],
                'kategori_keringanan' => ['nullable', 'string', 'max:50'],
            ]);

            if ($validator->fails()) {
                $this->errors[] = "Baris {$line}: " . implode(' ', $validator->errors()->all());
                continue;
            }

            if (isset($seenNisn[$data['NISN']])) {
                $this->errors[] = "Baris {$line}: NISN {$data['NISN']} duplikat di dalam file.";
                continue;
            }
            if (isset($seenNis[$data['NIS']])) {
                $this->errors[] = "Baris {$line}: NIS {$data['NIS']} duplikat di dalam file.";
                continue;
            }

            $seenNisn[$data['NISN']] = true;
            $seenNis[$data['NIS']] = true;

            if (Siswa::where('NISN', $data['NISN'])->exists()) {
                $this->errors[] = "Baris {$line}: NISN {$data['NISN']} sudah terdaftar.";
                continue;
            }
            if (Siswa::where('NIS', $data['NIS'])->exists()) {
                $this->errors[] = "Baris {$line}: NIS {$data['NIS']} sudah terdaftar.";
                continue;
            }
            // Username akun siswa = NISN (sesuai ketentuan)
            if (User::where('username', $data['NISN'])->exists()) {
                $this->errors[] = "Baris {$line}: Username/NISN {$data['NISN']} sudah digunakan oleh akun lain.";
                continue;
            }

            $namaKelas = $data['nama_kelas'];
            $namaTingkat = $data['nama_tingkat'];
            // Kompatibilitas format lama: nama_kelas masih berawalan tingkat (mis. "X PPLG 1").
            if (preg_match('/^(XII|XI|X)\s+(.+)$/i', $namaKelas, $m)) {
                $namaKelas = trim($m[2]);
                if ($namaTingkat === '') {
                    $namaTingkat = strtoupper($m[1]);
                }
            }

            $activeTahunAjaranId = TahunAjaran::activeId();
            $kelasQuery = Kelas::query()->where('nama_kelas', $namaKelas)->where('tingkat_kelas', $namaTingkat);
            $kelas = (clone $kelasQuery)->when($activeTahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $activeTahunAjaranId))->first()
                ?? $kelasQuery->first();
            if (! $kelas) {
                $fallbackQuery = Kelas::query()->where('nama_kelas', $namaKelas);
                $kelas = (clone $fallbackQuery)->when($activeTahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $activeTahunAjaranId))->first()
                    ?? $fallbackQuery->first();
            }
            if (! $kelas) {
                // Fallback terakhir untuk data lama yang belum dinormalisasi.
                $legacyQuery = Kelas::query()->where('nama_kelas', $data['nama_kelas']);
                $kelas = (clone $legacyQuery)->where('tingkat_kelas', $data['nama_tingkat'])->when($activeTahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $activeTahunAjaranId))->first()
                    ?? (clone $legacyQuery)->where('tingkat_kelas', $data['nama_tingkat'])->first()
                    ?? (clone $legacyQuery)->when($activeTahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $activeTahunAjaranId))->first()
                    ?? $legacyQuery->first();
            }
            if (! $kelas) {
                $this->errors[] = "Baris {$line}: Kelas '{$data['nama_kelas']}' tidak ditemukan.";
                continue;
            }

            $tingkatQuery = TingkatKelas::where('nama_tingkat', $namaTingkat);
            $tingkatCandidates = $tingkatQuery->get();
            $tingkat = $tingkatCandidates->first();

            if ($tingkatCandidates->count() > 1) {
                $kelasName = trim((string) ($kelas->nama_kelas ?? ''));
                $matchedByJurusan = $tingkatCandidates->first(function ($candidate) use ($kelasName) {
                    $jurusan = trim((string) ($candidate->jurusan ?? ''));
                    if ($jurusan === '' || $kelasName === '') {
                        return false;
                    }

                    return strcasecmp($kelasName, $jurusan) === 0
                        || str_starts_with(strtoupper($kelasName), strtoupper($jurusan . ' '))
                        || str_starts_with(strtoupper($kelasName), strtoupper($jurusan . '-'));
                });

                if ($matchedByJurusan) {
                    $tingkat = $matchedByJurusan;
                }
            }

            if (! $tingkat) {
                $this->errors[] = "Baris {$line}: Tingkat '{$namaTingkat}' tidak ditemukan.";
                continue;
            }

            $validRows[] = [
                'tingkat_id' => $tingkat->id,
                'username' => $data['NISN'],
                'password' => $data['tanggal_lahir'], // YYYY-MM-DD
                'nama_lengkap' => $data['nama_lengkap'],
                'NIS' => $data['NIS'],
                'NISN' => $data['NISN'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'kelas_id' => $kelas->id,
                'tahun_ajaran_id' => TahunAjaran::activeId(),
                'tahun_masuk' => $data['tahun_masuk'],
                'nama_wali' => $data['nama_wali'],
                'no_hp_wali' => $data['no_hp_wali'],
                'status' => $data['status'],
                'kategori_keringanan' => $data['kategori_keringanan'] ?: 'Reguler',
            ];
        }

        if (! empty($this->errors)) {
            return;
        }

        if (empty($validRows)) {
            $this->errors[] = 'Tidak ada baris data valid yang ditemukan.';
            return;
        }

        DB::transaction(function () use ($validRows) {
            foreach ($validRows as $row) {
                $user = User::create([
                    'name' => $row['nama_lengkap'],
                    'username' => $row['username'],
                    'email' => $this->makeUniqueEmail($row['nama_lengkap'], $row['NISN']),
                    'password' => $row['password'],
                    'role' => 'siswa',
                    'status' => $this->mapUserStatus($row['status']),
                ]);

                $siswa = Siswa::create([
                    'user_id' => $user->id,
                    'tingkat_id' => $row['tingkat_id'],
                    'username' => $row['username'],
                    'nama_lengkap' => $row['nama_lengkap'],
                    'NIS' => $row['NIS'],
                    'NISN' => $row['NISN'],
                    'jenis_kelamin' => $row['jenis_kelamin'],
                    'tanggal_lahir' => $row['tanggal_lahir'],
                    'kelas_id' => $row['kelas_id'],
                    'tahun_ajaran_id' => $row['tahun_ajaran_id'] ?? TahunAjaran::activeId(),
                    'tahun_masuk' => $row['tahun_masuk'],
                    'nama_wali' => $row['nama_wali'],
                    'no_hp_wali' => $row['no_hp_wali'],
                    'status' => $row['status'],
                    'kategori_keringanan' => $row['kategori_keringanan'],
                ]);

                if (! empty($row['tahun_ajaran_id'])) {
                    RiwayatKelas::updateOrCreate(
                        ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $row['tahun_ajaran_id']],
                        [
                            'kelas_asal_id' => $siswa->kelas_id,
                            'kelas_tujuan_id' => $siswa->kelas_id,
                            'tingkat_id' => $siswa->tingkat_id,
                            'jenis' => 'pindah_kelas',
                            'status_akhir' => $siswa->status,
                            'keterangan' => 'Penempatan awal hasil import.',
                            'tanggal_proses' => now()->toDateString(),
                        ]
                    );
                }
            }
        });

        $this->importedCount = count($validRows);
    }
}
