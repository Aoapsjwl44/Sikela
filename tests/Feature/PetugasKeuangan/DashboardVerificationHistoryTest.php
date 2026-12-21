<?php

namespace Tests\Feature\PetugasKeuangan;

use App\Http\Controllers\PetugasKeuangan\DashboardController;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardVerificationHistoryTest extends TestCase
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

        Schema::connection('dashboard_test')->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::connection('dashboard_test')->create('tingkat_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tingkat');
        });
        Schema::connection('dashboard_test')->create('tahun_ajaran', function (Blueprint $table) {
            $table->id();
            $table->string('tahun');
            $table->boolean('is_active');
        });
        Schema::connection('dashboard_test')->create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
            $table->decimal('nominal', 12, 2)->nullable();
        });
        Schema::connection('dashboard_test')->create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('NIS')->nullable();
            $table->foreignId('kelas_id')->nullable();
            $table->foreignId('tingkat_id')->nullable();
            $table->string('status');
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::connection('dashboard_test')->create('transaksi_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id');
            $table->foreignId('tahun_ajaran_id');
            $table->decimal('nominal_bayar', 12, 2);
            $table->string('status');
            $table->dateTime('tanggal_bayar');
            $table->string('nomor_kuitansi')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->string('bukti_bayar')->nullable();
        });

        DB::table('users')->insert(['id' => 1, 'name' => 'Petugas']);
        DB::table('tingkat_kelas')->insert(['id' => 10, 'nama_tingkat' => 'X']);
        DB::table('tahun_ajaran')->insert(['id' => 20, 'tahun' => '2026/2027', 'is_active' => true]);
        DB::table('kelas')->insert(['id' => 30, 'nama_kelas' => 'X RPL 1', 'nominal' => 350000]);
        DB::table('siswa')->insert([
            ['id' => 40, 'nama_lengkap' => 'Siswa Disetujui', 'NIS' => 'NIS40', 'kelas_id' => 30, 'tingkat_id' => 10, 'status' => 'Aktif'],
            ['id' => 41, 'nama_lengkap' => 'Siswa Ditolak', 'NIS' => 'NIS41', 'kelas_id' => 30, 'tingkat_id' => 10, 'status' => 'Aktif'],
            ['id' => 42, 'nama_lengkap' => 'Siswa Menunggu', 'NIS' => 'NIS42', 'kelas_id' => 30, 'tingkat_id' => 10, 'status' => 'Aktif'],
            ['id' => 43, 'nama_lengkap' => 'Siswa Tingkat Lain', 'NIS' => 'NIS43', 'kelas_id' => 30, 'tingkat_id' => 11, 'status' => 'Aktif'],
        ]);
        DB::table('transaksi_spp')->insert([
            ['id' => 101, 'siswa_id' => 40, 'tahun_ajaran_id' => 20, 'nominal_bayar' => 350000, 'status' => 'lunas', 'tanggal_bayar' => '2026-12-20 10:00:00', 'verified_at' => '2026-12-20 11:00:00', 'verified_by' => 1, 'catatan_verifikasi' => null, 'bukti_bayar' => 'bukti-spp/approved.jpg'],
            ['id' => 102, 'siswa_id' => 41, 'tahun_ajaran_id' => 20, 'nominal_bayar' => 350000, 'status' => 'ditolak', 'tanggal_bayar' => '2026-12-19 10:00:00', 'verified_at' => '2026-12-19 11:00:00', 'verified_by' => 1, 'catatan_verifikasi' => 'Bukti tidak terbaca', 'bukti_bayar' => 'bukti-spp/rejected.jpg'],
            ['id' => 103, 'siswa_id' => 42, 'tahun_ajaran_id' => 20, 'nominal_bayar' => 350000, 'status' => 'menunggu_verifikasi', 'tanggal_bayar' => '2026-12-21 10:00:00', 'verified_at' => null, 'verified_by' => null, 'catatan_verifikasi' => null, 'bukti_bayar' => 'bukti-spp/pending.jpg'],
            ['id' => 104, 'siswa_id' => 43, 'tahun_ajaran_id' => 20, 'nominal_bayar' => 350000, 'status' => 'lunas', 'tanggal_bayar' => '2026-12-20 10:00:00', 'verified_at' => '2026-12-20 12:00:00', 'verified_by' => 1, 'catatan_verifikasi' => null, 'bukti_bayar' => 'bukti-spp/other-level.jpg'],
        ]);
    }

    protected function tearDown(): void
    {
        DB::purge('dashboard_test');
        DB::setDefaultConnection($this->defaultConnection);

        parent::tearDown();
    }

    public function test_dashboard_lists_processed_verifications_for_the_assigned_level(): void
    {
        $petugas = (new User)->forceFill(['id' => 1, 'tingkat_id' => 10]);
        auth()->setUser($petugas);

        $view = app(DashboardController::class)->index();
        $riwayat = $view->getData()['riwayatVerifikasi'];

        $this->assertSame([101, 102], $riwayat->getCollection()->pluck('id')->all());
        $this->assertSame('Siswa Disetujui', $riwayat->first()->nama_lengkap);
        $this->assertSame('Bukti tidak terbaca', $riwayat->getCollection()->last()->catatan_verifikasi);
    }
}
