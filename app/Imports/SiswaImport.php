<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TingkatKelas;
use App\Models\User;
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

    private function makeUniqueEmail(string $username): string
    {
        $base = preg_replace('/[^a-zA-Z0-9._-]/', '', $username) ?: 'siswa';
        $email = $base . '@siswa.gmail.com';
        $counter = 1;

        while (User::where('email', $email)->exists()) {
            $email = $base . $counter . '@siswa.gmail.com';
            $counter++;
        }

        return $email;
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
            'username',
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
        $seenUsername = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2; // baris 1 = heading

            $data = [
                'NISN' => trim((string) ($row['nisn'] ?? '')),
                'NIS' => trim((string) ($row['nis'] ?? '')),
                'nama_lengkap' => trim((string) ($row['nama_lengkap'] ?? '')),
                'username' => trim((string) ($row['username'] ?? '')),
                'password' => trim((string) ($row['password'] ?? '')),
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
                'username' => ['required', 'string', 'max:100', 'alpha_dash'],
                'password' => ['nullable', 'string', 'min:6'],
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
            if (isset($seenUsername[$data['username']])) {
                $this->errors[] = "Baris {$line}: Username {$data['username']} duplikat di dalam file.";
                continue;
            }

            $seenNisn[$data['NISN']] = true;
            $seenNis[$data['NIS']] = true;
            $seenUsername[$data['username']] = true;

            if (Siswa::where('NISN', $data['NISN'])->exists()) {
                $this->errors[] = "Baris {$line}: NISN {$data['NISN']} sudah terdaftar.";
                continue;
            }
            if (Siswa::where('NIS', $data['NIS'])->exists()) {
                $this->errors[] = "Baris {$line}: NIS {$data['NIS']} sudah terdaftar.";
                continue;
            }
            if (Siswa::where('username', $data['username'])->exists() || User::where('username', $data['username'])->exists()) {
                $this->errors[] = "Baris {$line}: Username {$data['username']} sudah digunakan.";
                continue;
            }

            $kelas = Kelas::where('nama_kelas', $data['nama_kelas'])->where('tingkat_kelas', $data['nama_tingkat'])->first();
            if (! $kelas) {
                $kelas = Kelas::where('nama_kelas', $data['nama_kelas'])->first();
            }
            if (! $kelas) {
                $this->errors[] = "Baris {$line}: Kelas '{$data['nama_kelas']}' tidak ditemukan.";
                continue;
            }

            $tingkatQuery = TingkatKelas::where('nama_tingkat', $data['nama_tingkat']);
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
                $this->errors[] = "Baris {$line}: Tingkat '{$data['nama_tingkat']}' tidak ditemukan.";
                continue;
            }

            $validRows[] = [
                'tingkat_id' => $tingkat->id,
                'username' => $data['username'],
                'password' => $data['password'] !== '' ? $data['password'] : $data['NIS'],
                'nama_lengkap' => $data['nama_lengkap'],
                'NIS' => $data['NIS'],
                'NISN' => $data['NISN'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'kelas_id' => $kelas->id,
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
                    'email' => $this->makeUniqueEmail($row['username']),
                    'password' => $row['password'],
                    'role' => 'siswa',
                    'status' => $this->mapUserStatus($row['status']),
                ]);

                Siswa::create([
                    'user_id' => $user->id,
                    'tingkat_id' => $row['tingkat_id'],
                    'username' => $row['username'],
                    'nama_lengkap' => $row['nama_lengkap'],
                    'NIS' => $row['NIS'],
                    'NISN' => $row['NISN'],
                    'jenis_kelamin' => $row['jenis_kelamin'],
                    'kelas_id' => $row['kelas_id'],
                    'tahun_masuk' => $row['tahun_masuk'],
                    'nama_wali' => $row['nama_wali'],
                    'no_hp_wali' => $row['no_hp_wali'],
                    'status' => $row['status'],
                    'kategori_keringanan' => $row['kategori_keringanan'],
                ]);
            }
        });

        $this->importedCount = count($validRows);
    }
}