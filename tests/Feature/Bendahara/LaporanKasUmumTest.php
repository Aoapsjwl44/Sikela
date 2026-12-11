<?php

namespace Tests\Feature\Bendahara;

use App\Exports\KasUmumLaporanExport;
use App\Http\Controllers\Bendahara\KasUmumController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LaporanKasUmumTest extends TestCase
{
    private string $defaultConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->defaultConnection = config('database.default');
        config([
            'database.connections.laporan_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
            'database.default' => 'laporan_test',
        ]);
        DB::purge('laporan_test');
        DB::setDefaultConnection('laporan_test');

        Schema::connection('laporan_test')->create('kas_umum', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaki');
            $table->string('tipe_transaksi');
            $table->decimal('nominal', 12, 2);
            $table->date('tanggal_transaksi');
            $table->text('keterangan')->nullable();
        });
        Schema::connection('laporan_test')->create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('NIS');
        });
        Schema::connection('laporan_test')->create('transaksi_spp', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->decimal('nominal_bayar', 12, 2);
            $table->dateTime('tanggal_bayar');
            $table->string('catatan')->nullable();
            $table->string('bulan_saat_bayar');
            $table->string('metode_pembayaran');
        });

        DB::table('kas_umum')->insert([
            'kode_transaki' => 'TRX-IN-20260301-001',
            'tipe_transaksi' => 'pemasukan_non_spp',
            'nominal' => 100000,
            'tanggal_transaksi' => '2026-03-01',
            'keterangan' => 'Donasi',
        ]);
        DB::table('kas_umum')->insert([
            'kode_transaki' => 'TRX-OUT-20260303-001',
            'tipe_transaksi' => 'pengeluaran',
            'nominal' => 40000,
            'tanggal_transaksi' => '2026-03-03',
            'keterangan' => 'Alat tulis',
        ]);
        DB::table('siswa')->insert([
            'id' => 1,
            'nama_lengkap' => 'Rina',
            'NIS' => '12345',
        ]);
        DB::table('transaksi_spp')->insert([
            'id' => 1,
            'siswa_id' => 1,
            'nominal_bayar' => 200000,
            'tanggal_bayar' => '2026-03-02 09:00:00',
            'catatan' => 'Pembayaran bulan Maret',
            'bulan_saat_bayar' => 'maret',
            'metode_pembayaran' => 'tunai',
        ]);
    }

    protected function tearDown(): void
    {
        DB::purge('laporan_test');
        DB::setDefaultConnection($this->defaultConnection);

        parent::tearDown();
    }

    public function test_pemasukan_filter_includes_spp_and_non_spp_in_report_totals(): void
    {
        $response = app(KasUmumController::class)->laporan(Request::create('/bendahara/laporan', 'GET', [
            'bulan' => 3,
            'tahun' => 2026,
            'tipe' => 'pemasukan',
        ]));
        $data = $response->getData();

        $this->assertEquals(300000, $data['totalPemasukan']);
        $this->assertEquals(0, $data['totalPengeluaran']);
        $this->assertEquals(300000, $data['saldo']);
        $this->assertCount(2, $data['laporans']);
        $this->assertEqualsCanonicalizing(
            ['pemasukan_non_spp', 'pemasukan_spp'],
            $data['laporans']->pluck('tipe_transaksi')->all()
        );
    }

    public function test_all_type_totals_and_excel_export_include_spp_payments(): void
    {
        $response = app(KasUmumController::class)->laporan(Request::create('/bendahara/laporan', 'GET', [
            'bulan' => 3,
            'tahun' => 2026,
        ]));
        $data = $response->getData();

        $this->assertEquals(300000, $data['totalPemasukan']);
        $this->assertEquals(40000, $data['totalPengeluaran']);
        $this->assertEquals(260000, $data['saldo']);

        Excel::fake();
        app(KasUmumController::class)->exportExcel(Request::create('/bendahara/laporan/export/excel', 'GET', [
            'bulan' => 3,
            'tahun' => 2026,
            'tipe' => 'pemasukan',
        ]));

        Excel::assertDownloaded('laporan-kas-umum-2026-3.xlsx', function ($export) {
            if (!$export instanceof KasUmumLaporanExport) {
                return false;
            }

            $rows = $export->query()->get();
            $mappedRows = $rows->map(fn ($row) => $export->map($row));

            return $rows->count() === 2
                && $mappedRows->contains(fn ($row) => $row[2] === 'Pemasukan SPP' && $row[4] === 200000.0);
        });
    }
}
