<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChatbotKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chatbot_knowledge')->upsert([
            [
                'id' => 1,
                'target_audience' => 'pembayaran_siswa',
                'kata_kunci' => 'tagihan, spp, bayar, pembayaran, nominal',
                'pertanyaaan' => 'Bagaimana cara melihat tagihan SPP?',
                'jawaban' => 'Kamu bisa membuka menu Tagihan atau klik tombol Bayar Tagihan di Dashboard untuk melihat tagihan SPP.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'target_audience' => 'pembayaran_siswa',
                'kata_kunci' => 'verifikasi, menunggu, pembayaran, transaksi, bendahara',
                'pertanyaaan' => 'Kenapa pembayaran saya masih menunggu verifikasi?',
                'jawaban' => 'Status Menunggu Verifikasi berarti pembayaranmu sedang diperiksa bendahara. Kamu bisa memantau statusnya di halaman Riwayat Pembayaran.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'target_audience' => 'pembayaran_siswa',
                'kata_kunci' => 'surat, pengajuan, layanan, administrasi',
                'pertanyaaan' => 'Bagaimana cara mengajukan surat?',
                'jawaban' => 'Buka menu Layanan lalu pilih Pengajuan untuk mengajukan surat. Status pengajuan bisa dipantau melalui menu Status Layanan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'target_audience' => 'pembayaran_siswa',
                'kata_kunci' => 'riwayat, pembayaran, transaksi, lunas',
                'pertanyaaan' => 'Bagaimana cara melihat riwayat pembayaran?',
                'jawaban' => 'Buka menu Riwayat Pembayaran atau klik Lihat Semua pada bagian Riwayat Pembayaran di Dashboard.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['id'], ['target_audience', 'kata_kunci', 'pertanyaaan', 'jawaban', 'updated_at']);
    }
}
