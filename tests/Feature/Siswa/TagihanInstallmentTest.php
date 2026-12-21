<?php

namespace Tests\Feature\Siswa;

use App\Models\TransaksiSpp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TagihanInstallmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_pay_remaining_balance_and_cannot_pay_more_than_annual_total(): void
    {
        Storage::fake('public');

        $now = now();
        $tahunAjaranId = DB::table('tahun_ajaran')->insertGetId([
            'tahun' => '2026/2027',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $tingkatId = DB::table('tingkat_kelas')->insertGetId([
            'nama_tingkat' => 'X',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $kelasId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'X RPL 1',
            'tingkat_kelas' => 'X',
            'tahun_ajaran' => '2026/2027',
            'nominal' => 3500000,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $user = User::factory()->create(['role' => 'siswa']);
        $siswaId = DB::table('siswa')->insertGetId([
            'user_id' => $user->id,
            'tingkat_id' => $tingkatId,
            'username' => 'siswa-test',
            'nama_lengkap' => 'Siswa Uji',
            'NIS' => 'NIS-TEST-1',
            'NISN' => '1234567890',
            'jenis_kelamin' => 'Laki-laki',
            'kelas_id' => $kelasId,
            'tahun_masuk' => 2026,
            'nama_wali' => 'Wali Uji',
            'status' => 'Aktif',
            'kategori_keringanan' => 'Reguler',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        TransaksiSpp::create([
            'siswa_id' => $siswaId,
            'tahun_ajaran_id' => $tahunAjaranId,
            'nominal_bayar' => 1500000,
            'metode_pembayaran' => 'transfer',
            'status' => 'lunas',
            'tanggal_bayar' => $now,
        ]);

        $this->actingAs($user)
            ->from(route('siswa.tagihan.bayar'))
            ->post(route('siswa.tagihan.store'), $this->paymentPayload($tahunAjaranId, 2000001))
            ->assertSessionHasErrors('nominal_bayar');

        $this->actingAs($user)
            ->post(route('siswa.tagihan.store'), $this->paymentPayload($tahunAjaranId, 2000000))
            ->assertRedirect(route('siswa.pembayaran.index'));

        $this->assertSame(2, TransaksiSpp::where('siswa_id', $siswaId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->count());
        $this->assertSame(3500000.0, (float) TransaksiSpp::where('siswa_id', $siswaId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->sum('nominal_bayar'));

        $this->actingAs($user)
            ->from(route('siswa.tagihan.bayar'))
            ->post(route('siswa.tagihan.store'), $this->paymentPayload($tahunAjaranId, 1))
            ->assertSessionHasErrors('tahun_ajaran_id');

        $this->assertSame(2, TransaksiSpp::where('siswa_id', $siswaId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->count());
    }

    private function paymentPayload(int $tahunAjaranId, int $amount): array
    {
        return [
            'tahun_ajaran_id' => $tahunAjaranId,
            'tingkat_saat_bayar' => 'X',
            'nominal_bayar' => $amount,
            'metode_pembayaran' => 'transfer',
            'tanggal_bayar' => today()->toDateString(),
            'bukti_bayar' => UploadedFile::fake()->image('bukti.png'),
        ];
    }
}
