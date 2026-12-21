<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedStaffAccounts();

        $this->call([
            SiswaAccountSeeder::class, // akun siswa (username = NISN, password = YYYY-MM-DD tanggal lahir)
            MasterDataSeeder::class,
            SiswaSeeder::class,
            TagihanDanTransaksiSeeder::class,
            DistribusiTagihanSeeder::class,
            PengajuanAnggaranSeeder::class,
            PemasukanPengeluaranUmumSeeder::class,
            KontenPublikSeeder::class,
            ChatbotKnowledgeSeeder::class,
        ]);
    }

    private function seedStaffAccounts(): void
    {
        foreach ($this->staffAccounts() as $account) {
            User::updateOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'role' => $account['role'],
                    'status' => 'aktif',
                    'password' => $account['password'], // cast 'hashed' di model User
                ]
            );
        }
    }

    /**
     * @return array<int, array{name:string,username:string,email:string,role:string,password:string}>
     */
    private function staffAccounts(): array
    {
        return [
            [
                'name' => 'Rina Marlina, S.E.',
                'username' => 'admin',
                'email' => 'rina.marlina.sikela@gmail.com',
                'role' => 'admin',
                'password' => 'admin sikela 123',
            ],
            [
                'name' => 'Dedi Hermawan, A.Md.',
                'username' => 'bendahara',
                'email' => 'dedi.hermawan.sikela@gmail.com',
                'role' => 'bendahara',
                'password' => 'bendahara sikela 123',
            ],
            [
                'name' => 'Sari Puspita, S.Ak.',
                'username' => 'petugas_sikela1',
                'email' => 'sari.puspita.sikela@gmail.com',
                'role' => 'petugas_keuangan',
                'password' => 'petugas 1 sikela 2026',
            ],
            [
                'name' => 'Agus Firmansyah, S.E.',
                'username' => 'petugas_sikela2',
                'email' => 'agus.firmansyah.sikela@gmail.com',
                'role' => 'petugas_keuangan',
                'password' => 'petugas 2 sikela 2026',
            ],
            [
                'name' => 'Nia Kurniasih, A.Md.',
                'username' => 'petugas_sikela3',
                'email' => 'nia.kurniasih.sikela@gmail.com',
                'role' => 'petugas_keuangan',
                'password' => 'petugas 3 sikela 2026',
            ],
        ];
    }
}
