<?php

namespace Tests\Feature\Bendahara;

use App\Http\Controllers\Bendahara\DashboardController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardSummaryTest extends TestCase
{
    private string $defaultConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->defaultConnection = config('database.default');
        config([
            'database.connections.dashboard_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
            'database.default' => 'dashboard_test',
        ]);
        DB::purge('dashboard_test');
        DB::setDefaultConnection('dashboard_test');

        Schema::connection('dashboard_test')->create('kas_umum', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaki');
            $table->string('tipe_transaksi');
            $table->decimal('nominal', 12, 2);
            $table->date('tanggal_transaksi');
        });
        Schema::connection('dashboard_test')->create('transaksi_spp', function (Blueprint $table) {
            $table->id();
            $table->decimal('nominal_bayar', 12, 2);
            $table->dateTime('tanggal_bayar');
        });
        Schema::connection('dashboard_test')->create('tunggakan_siswa', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_tagihan', 12, 2);
            $table->decimal('sudah_dibayar', 12, 2);
            $table->decimal('sisa_tunggakan', 12, 2);
        });
        Schema::connection('dashboard_test')->create('pengajuan_dana', function (Blueprint $table) {
            $table->id();
            $table->string('status_pengajuan');
        });

        DB::table('kas_umum')->insert([
            ['kode_transaki' => 'IN-2026', 'tipe_transaksi' => 'pemasukan_non_spp', 'nominal' => 150000, 'tanggal_transaksi' => '2026-03-01'],
            ['kode_transaki' => 'OUT-2026', 'tipe_transaksi' => 'pengeluaran', 'nominal' => 30000, 'tanggal_transaksi' => '2026-03-02'],
            ['kode_transaki' => 'IN-2025', 'tipe_transaksi' => 'pemasukan_non_spp', 'nominal' => 25000, 'tanggal_transaksi' => '2025-03-01'],
            ['kode_transaki' => 'OUT-2025', 'tipe_transaksi' => 'pengeluaran', 'nominal' => 10000, 'tanggal_transaksi' => '2025-03-02'],
        ]);
        DB::table('transaksi_spp')->insert([
            ['nominal_bayar' => 200000, 'tanggal_bayar' => '2026-03-01 09:00:00'],
            ['nominal_bayar' => 50000, 'tanggal_bayar' => '2025-03-01 09:00:00'],
        ]);
        DB::table('tunggakan_siswa')->insert([
            ['total_tagihan' => 1000000, 'sudah_dibayar' => 300000, 'sisa_tunggakan' => 700000],
            ['total_tagihan' => 500000, 'sudah_dibayar' => 500000, 'sisa_tunggakan' => 0],
        ]);
    }

    protected function tearDown(): void
    {
        DB::purge('dashboard_test');
        DB::setDefaultConnection($this->defaultConnection);

        parent::tearDown();
    }

    public function test_dashboard_cards_use_the_requested_year_and_correct_transaction_sources(): void
    {
        $response = app(DashboardController::class)->index(Request::create('/bendahara/dashboard', 'GET', [
            'tahun' => 2026,
        ]));
        $data = $response->getData();

        $this->assertEquals(150000, $data['totalPemasukan']);
        $this->assertEquals(30000, $data['totalPengeluaran']);
        $this->assertEquals(385000, $data['saldoKas']);
        $this->assertEquals(700000, $data['totalTagihanSiswa']);
        $this->assertEquals(250000, $data['pembayaranDiterima']);
    }
}
