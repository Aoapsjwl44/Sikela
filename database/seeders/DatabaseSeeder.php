<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Sikela',
                'email' => 'admin.sikela@gmail.com',
                'role' => 'admin',
                'status' => 'active',
                'password' => 'admin sikela 123',
            ]
        );

        // 2. Bendahara
        User::updateOrCreate(
            ['username' => 'bendahara'],
            [
                'name' => 'Bendahara Sikela',
                'email' => 'bendahara.sikela@gmail.com',
                'role' => 'bendahara',
                'status' => 'active',
                'password' => 'bendahara sikela 123',
            ]
        );

        // 3. Petugas Keuangan 1
        User::updateOrCreate(
            ['username' => 'petugas_sikela1'],
            [
                'name' => 'Petugas Keuangan 1',
                'email' => 'keuangan1.sikela@gmail.com',
                'role' => 'petugas_keuangan',
                'status' => 'active',
                'password' => 'petugas 1 sikela 2026',
            ]
        );

        // 4. Petugas Keuangan 2
        User::updateOrCreate(
            ['username' => 'petugas_sikela2'],
            [
                'name' => 'Petugas Keuangan 2',
                'email' => 'keuangan2.sikela@gmail.com',
                'role' => 'petugas_keuangan',
                'status' => 'active',
                'password' => 'petugas 2 sikela 2026',
            ]
        );

        // 5. Siswa (username = NISN, password = tahun-bulan-tanggal)
        User::updateOrCreate(
            ['username' => '0081234567'],
            [
                'name' => 'Siswa Contoh',
                'email' => 'siswa0081234567@gmail.com',
                'role' => 'siswa',
                'status' => 'active',
                'password' => '2008-05-17',
            ]
        );

        // Panggil seeder pengetahuan chatbot
        $this->call([
            ChatbotKnowledgeSeeder::class,
        ]);
    }
}