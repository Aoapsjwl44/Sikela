<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SiswaAccountSeeder extends Seeder
{
    /**
     * Sumber data kanonik akun siswa.
     * Username = NISN, password = tanggal_lahir (YYYY-MM-DD).
     *
     * @return array<int, array<string, string>>
     */
    public static function studentRecords(): array
    {
        // 6 jurusan per tingkat (X, XI, XII) = 18 kelas. 200 siswa didistribusikan merata.
        $jurusan = ['PPLG', 'TJKT', 'DKV', 'AKL', 'MPLB', 'BDP'];
        $classes = [];
        foreach (['X', 'XI', 'XII'] as $tingkat) {
            foreach ($jurusan as $namaJurusan) {
                $classes[] = ['tingkat' => $tingkat, 'kelas' => $namaJurusan];
            }
        }

        $maleFirst = [
            'Aditya','Bagas','Bima','Dimas','Fajar','Farhan','Galih','Hadi','Ilham','Joko',
            'Kamal','Lutfi','Nanda','Omar','Pandu','Rafi','Raka','Tegar','Vino','Yusuf',
            'Ardi','Bayu','Candra','Davin','Eko','Fikri','Gilang','Hendra','Indra','Januar',
            'Kresna','Lucky','Made','Naufal','Oscar','Prasetya','Qomar','Rasya','Satria','Tirta',
            'Utama','Vian','Wisnu','Yoga','Zaki','Akbar','Bryan','Daffa','Erwin','Fauzan',
            'Guntur','Hafidz','Iqbal','Jaya','Kevin','Lukman','Nabil','Panji','Qadir','Reza',
            'Surya','Tama','Umar','Varel','Wildan','Yazid','Zidan','Arfan','Bintang','Cahyo',
            'Deni','Evan','Farel','Ghani','Hanif','Irfan','Jefri','Khalid','Lendra','Miko',
            'Novan','Oka','Prima','Rendy','Salman','Taufik','Usman','Wira','Yogi','Zain',
            'Aldo','Bram','Chandra','Dito','Elang','Fadhil','Gibran','Harun','Ivan','Jamal',
        ];
        $femaleFirst = [
            'Alya','Citra','Dewi','Eka','Fitri','Gita','Hana','Intan','Jihan','Kiki',
            'Laila','Maya','Nadia','Olivia','Putri','Qonita','Rani','Salsa','Tiara','Utami',
            'Vina','Wulan','Yasmin','Zahra','Aulia','Bella','Cantika','Della','Elisa','Farah',
            'Gadis','Helena','Indah','Jelita','Kartika','Laras','Mutiara','Nabila','Oktavia','Priska',
            'Queena','Raisa','Safira','Talita','Ulfa','Viona','Widya','Yuni','Zalfa','Amelia',
            'Bunga','Cahya','Dara','Euis','Fadhila','Gina','Hilda','Isyana','Jasmine','Kayla',
            'Lestari','Melati','Nayla','Oktaviani','Puspita','Qirana','Ratih','Syifa','Tania','Ulfah',
            'Vania','Winda','Yolanda','Zivana','Anisa','Balqis','Celine','Dian','Erlin','Fitria',
            'Gresia','Hasna','Inaya','Juwita','Karina','Lina','Mira','Nisa','Ovi','Paramita',
            'Ririn','Sinta','Tari','Umi','Vera','Weni','Yuliana','Zara','Aini','Berlian',
        ];
        $lastNames = [
            'Pratama','Nugraha','Saputra','Ramadhan','Hidayat','Maulana','Firmansyah','Setiawan','Wibowo','Santoso',
            'Putra','Kurniawan','Prasetyo','Permana','Siregar','Pangestu','Utama','Mahendra','Gunawan','Wijaya',
            'Lestari','Anggraini','Maharani','Wulandari','Salsabila','Permata','Amelia','Rahmawati','Safitri','Anjani',
            'Oktaviani','Nuraini','Puspitasari','Kusuma','Aprilia','Azzahra','Kartika','Marlina','Rahayu','Aulia',
            'Fitriani','Prakoso','Ramadhani','Annisa','Yuliani','Ramdani','Lathifah','Ardiansyah','Damayanti','Alfarizi',
            'Budiman','Hermawan','Hakim','Fauzan','Saputri','Handayani','Susanti','Pertiwi','Hapsari','Cahyani',
        ];

        $total = 200;
        $base = intdiv($total, count($classes)); // 22
        $extra = $total % count($classes); // 2

        $students = [];
        $maleIndex = 0;
        $femaleIndex = 0;
        $global = 0;

        foreach ($classes as $classIndex => $class) {
            $count = $base + ($classIndex < $extra ? 1 : 0);
            for ($i = 0; $i < $count; $i++) {
                $global++;
                $isMale = ($global % 2) === 1;

                if ($isMale) {
                    $first = $maleFirst[$maleIndex % count($maleFirst)];
                    $last = $lastNames[($maleIndex + $classIndex * 3) % count($lastNames)];
                    // pastikan kombinasi unik
                    $name = $first . ' ' . $last;
                    $suffixIndex = intdiv($maleIndex, count($maleFirst));
                    if ($suffixIndex > 0) {
                        $last2 = $lastNames[($maleIndex + $classIndex * 3 + $suffixIndex * 7) % count($lastNames)];
                        $name = $first . ' ' . $last2;
                    }
                    $maleIndex++;
                } else {
                    $first = $femaleFirst[$femaleIndex % count($femaleFirst)];
                    $last = $lastNames[($femaleIndex + $classIndex * 5 + 11) % count($lastNames)];
                    $name = $first . ' ' . $last;
                    $suffixIndex = intdiv($femaleIndex, count($femaleFirst));
                    if ($suffixIndex > 0) {
                        $last2 = $lastNames[($femaleIndex + $classIndex * 5 + 11 + $suffixIndex * 9) % count($lastNames)];
                        $name = $first . ' ' . $last2;
                    }
                    $femaleIndex++;
                }

                $name = self::uniqueName($name, $students);

                $levelCode = match ($class['tingkat']) {
                    'X' => '1',
                    'XI' => '2',
                    'XII' => '3',
                    default => '9',
                };
                $classCode = (string) ($classIndex + 1);
                $seq = str_pad((string) $global, 3, '0', STR_PAD_LEFT);
                // NISN: 10 digit unik, deterministik (tanpa makna sensitif)
                $nisn = '008' . $levelCode . $classCode . str_pad((string) $global, 4, '0', STR_PAD_LEFT); // 10 digit
                // NIS: 8 digit unik
                $nis = '2026' . str_pad((string) $global, 4, '0', STR_PAD_LEFT); // 8 digit

                $birthYear = match ($class['tingkat']) {
                    'X' => 2010,
                    'XI' => 2009,
                    'XII' => 2008,
                    default => 2009,
                };
                $tanggalLahir = self::birthDate($birthYear, $global);

                $email = self::buildUniqueEmail($name, $students);

                $students[] = [
                    'nisn' => $nisn,
                    'nis' => $nis,
                    'nama' => $name,
                    'jk' => $isMale ? 'Laki-laki' : 'Perempuan',
                    'lahir' => $tanggalLahir,
                    'kelas' => $class['kelas'],
                    'tingkat' => $class['tingkat'],
                    'status' => 'Aktif',
                    'email' => $email,
                ];
            }
        }

        return $students;
    }

    public function run(): void
    {
        $records = self::studentRecords();
        $canonicalNisns = array_column($records, 'nisn');

        foreach ($records as $student) {
            $this->seedStudentAccount($student);
        }

        $this->pruneStaleSeededAccounts($canonicalNisns);
    }

    /**
     * @param  array<string, string>  $student
     */
    private function seedStudentAccount(array $student): void
    {
        $isActive = strtolower($student['status']) === 'aktif';

        $existing = User::where('username', $student['nisn'])->first();
        if (! $existing && ! empty($student['email'])) {
            $existing = User::where('email', $student['email'])->first();
        }

        $payload = [
            'name' => $student['nama'],
            'username' => $student['nisn'],
            'email' => $student['email'],
            'role' => 'siswa',
            'status' => $isActive ? 'aktif' : 'nonaktif',
            'password' => $student['lahir'], // cast 'hashed' di model User
        ];

        if ($existing) {
            // Jangan timpa akun non-siswa yang kebetulan bentrok (jaga keamanan).
            if (($existing->role ?? '') !== 'siswa' && $existing->username !== $student['nisn']) {
                return;
            }

            // Jika email sudah dipakai user lain, beri email unik deterministik (tanpa angka).
            $emailOwner = User::where('email', $payload['email'])->where('id', '!=', $existing->id)->first();
            if ($emailOwner) {
                $payload['email'] = self::buildUniqueEmail($student['nama'] . ' ' . $student['kelas'], [
                    ['email' => $emailOwner->email],
                ]);
            }

            $existing->fill($payload);
            $existing->save();
            return;
        }

        // Jaga-jaga bentrok email dengan akun lain.
        $emailOwner = User::where('email', $payload['email'])->first();
        if ($emailOwner) {
            if (($emailOwner->role ?? '') === 'siswa') {
                $emailOwner->fill($payload);
                $emailOwner->save();
                return;
            }
            $payload['email'] = self::buildUniqueEmail($student['nama'] . ' ' . $student['kelas'], [
                ['email' => $emailOwner->email],
            ]);
        }

        User::create($payload);
    }

    /**
     * Hapus akun siswa dummy lama (pola seeder sebelumnya) yang tidak termasuk data kanonik.
     *
     * @param  array<int, string>  $canonicalNisns
     */
    private function pruneStaleSeededAccounts(array $canonicalNisns): void
    {
        User::query()
            ->where('role', 'siswa')
            ->whereNotIn('username', $canonicalNisns)
            ->where(function ($query): void {
                $query->where('username', 'like', '00700000%') // pola lama (40 data)
                    ->orWhere('username', 'like', '00%10010%')    // pola seeder kanonik sebelumnya
                    ->orWhere('username', 'like', '008%')         // pola seeder kanonik 200 siswa
                    ->orWhere('email', 'like', '%@siswa.gmail.com')
                    ->orWhere('email', 'like', '%@student.smk-nuris.sch.id');
            })
            ->get()
            ->each(function (User $user): void {
                // Relasi siswa.user_id memakai cascadeOnDelete; aman untuk akun dummy lama.
                $user->delete();
            });
    }

    /**
     * @param  array<int, array<string, string>>  $existing
     */
    private static function uniqueName(string $name, array $existing): string
    {
        $taken = [];
        foreach ($existing as $row) {
            $taken[strtolower($row['nama'])] = true;
        }
        $base = trim($name);
        $candidate = $base;
        $parts = preg_split('/\s+/', $base) ?: [$base];
        $first = $parts[0] ?? 'Siswa';
        $i = 2;
        $extraLast = ['Adriansyah','Alamsyah','Ardianto','Asmara','Atmaja','Baskara','Buana','Cahyadi','Darmawan','Dirgantara','Fadillah','Febrian','Halim','Hamzah','Ibrahim','Ikhsan','Julian','Kencana','Lesmana','Mulyana','Nugroho','Pradipta','Prakasa','Qudsi','Ramadan','Saptono','Suharto','Syahreza','Wicaksono','Yudhistira'];
        while (isset($taken[strtolower($candidate)])) {
            $candidate = $first . ' ' . $extraLast[($i + strlen($first)) % count($extraLast)];
            $i++;
            if ($i > 200) {
                $candidate = $base . ' ' . chr(97 + (($i - 201) % 26)) . chr(97 + (intdiv($i - 201, 26) % 26));
            }
        }
        return $candidate;
    }

    private static function birthDate(int $year, int $sequence): string
    {
        $month = (($sequence - 1) % 12) + 1;
        $day = (($sequence * 7) % 28) + 1; // 1..28 aman untuk semua bulan
        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    /**
     * Email unik berbasis nama, domain @gmail.com, TANPA angka.
     *
     * @param  array<int, array<string, string>>  $existing
     */
    private static function buildUniqueEmail(string $name, array $existing = []): string
    {
        $local = strtolower(trim((string) preg_replace('/[^a-z]+/', '.', strtolower($name)), '.'));
        $local = $local !== '' ? $local : 'siswa.sikela';

        $used = [];
        foreach ($existing as $row) {
            $e = strtolower((string) ($row['email'] ?? ''));
            if ($e !== '') $used[$e] = true;
        }

        $candidate = $local . '@gmail.com';
        if (! isset($used[$candidate])) {
            return $candidate;
        }

        $parts = array_values(array_filter(explode('.', $local)));
        $first = $parts[0] ?? $local;
        $last = $parts[count($parts) - 1] ?? $first;
        $initials = '';
        foreach ($parts as $part) {
            $initials .= substr($part, 0, 1);
        }
        $initials = trim($initials, '.');

        $letterSuffixes = ['a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z'];
        $tries = [
            $first . '.' . substr($last, 0, 1) . '.' . $last,
            $first . '.' . $initials,
            $initials . '.' . $last,
            $first . '.siswa',
            $last . '.siswa',
            $first . '.smk',
            $first . '.cjr',
            $last . '.cjr',
        ];

        foreach ($tries as $try) {
            $try = strtolower(trim((string) preg_replace('/[^a-z.]+/', '.', $try), '.'));
            if ($try === '') continue;
            $candidate = $try . '@gmail.com';
            if (! isset($used[$candidate])) {
                return $candidate;
            }
        }

        // Fallback deterministik huruf-only (tanpa angka)
        $hash = md5($name);
        $letters = '';
        foreach (str_split($hash) as $ch) {
            if (ctype_alpha($ch)) $letters .= strtolower($ch);
            if (strlen($letters) >= 6) break;
        }
        if ($letters === '') $letters = 'abcdef';
        foreach (str_split($letters) as $ch) {
            $candidate = $local . '.' . $ch . '@gmail.com';
            if (! isset($used[$candidate])) {
                return $candidate;
            }
        }

        // fallback terakhir: tambah beberapa huruf
        $candidate = $local . '.' . substr($letters, 0, 3) . '@gmail.com';
        $n = 0;
        while (isset($used[$candidate]) && $n < 26) {
            $candidate = $local . '.' . substr($letters, 0, 2) . $letterSuffixes[$n] . '@gmail.com';
            $n++;
        }
        return $candidate;
    }
}