<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\admin\UserController;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Verifikasi modul Manajemen Pengguna (password opsional di Edit Akun + Hapus Akun).
 *
 * Memakai DatabaseTransactions agar seluruh perubahan di-rollback dan data asli aman.
 */
class UserManagementTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::query()->where('role', 'admin')->firstOrFail();
    }

    private function makeUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Pengguna Uji',
            'username' => 'uji_' . uniqid(),
            'email' => 'uji_' . uniqid() . '@sikela.test',
            'role' => 'bendahara',
            'status' => 'aktif',
            'password' => 'PasswordLama123',
        ], $attributes));
    }

    private function payload(User $user, array $overrides = []): array
    {
        return array_merge([
            'user_id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
            'status' => $user->status,
            'password' => '',
            'password_confirmation' => '',
        ], $overrides);
    }

    public function test_edit_tanpa_password_mempertahankan_password_lama(): void
    {
        $user = $this->makeUser();
        $oldHash = $user->password;

        $response = $this->actingAs($this->admin)->put(route('admin.pengguna.update', $user), $this->payload($user, [
            'name' => 'Nama Diperbarui',
        ]));

        $response->assertRedirect(route('admin.pengguna.index'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nama Diperbarui', $user->name);
        $this->assertSame($oldHash, $user->password, 'Password lama tidak boleh berubah.');
        $this->assertTrue(Hash::check('PasswordLama123', $user->password));
    }

    public function test_edit_dengan_password_baru_menyimpan_hash_baru(): void
    {
        $user = $this->makeUser();
        $oldHash = $user->password;

        $response = $this->actingAs($this->admin)->put(route('admin.pengguna.update', $user), $this->payload($user, [
            'password' => 'PasswordBaru456',
            'password_confirmation' => 'PasswordBaru456',
        ]));

        $response->assertRedirect(route('admin.pengguna.index'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertNotSame($oldHash, $user->password);
        $this->assertTrue(Hash::check('PasswordBaru456', $user->password));
        $this->assertFalse(Hash::check('PasswordLama123', $user->password));
    }

    public function test_konfirmasi_password_tidak_cocok_ditolak_dan_password_tidak_berubah(): void
    {
        $user = $this->makeUser();
        $oldHash = $user->password;

        $response = $this->actingAs($this->admin)
            ->from(route('admin.pengguna.index'))
            ->put(route('admin.pengguna.update', $user), $this->payload($user, [
                'password' => 'PasswordBaru456',
                'password_confirmation' => 'BedaPassword789',
            ]));

        $response->assertRedirect(route('admin.pengguna.index'));
        $response->assertSessionHasErrors('password');

        $user->refresh();
        $this->assertSame($oldHash, $user->password);
        $this->assertArrayNotHasKey('password', session()->getOldInput(), 'Password tidak boleh di-flash balik ke form.');
    }

    public function test_password_kurang_dari_8_karakter_ditolak(): void
    {
        $user = $this->makeUser();
        $oldHash = $user->password;

        $response = $this->actingAs($this->admin)->put(route('admin.pengguna.update', $user), $this->payload($user, [
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ]));

        $response->assertSessionHasErrors('password');

        $user->refresh();
        $this->assertSame($oldHash, $user->password);
    }

    public function test_hapus_akun_menghapus_akses_tanpa_menghapus_data_pengumuman(): void
    {
        $user = $this->makeUser();

        $pengumumanId = DB::table('pengumuman')->insertGetId([
            'judul' => 'Pengumuman Uji Hapus Akun',
            'isi' => 'Isi pengumuman harus tetap ada.',
            'created_by' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.pengguna.destroy', $user));

        $response->assertRedirect(route('admin.pengguna.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseHas('pengumuman', ['id' => $pengumumanId, 'created_by' => null]);
    }

    public function test_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.pengguna.index'))
            ->delete(route('admin.pengguna.destroy', $this->admin))
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_guard_administrator_terakhir_menolak_penghapusan(): void
    {
        // Sementara jadikan hanya satu admin di dalam transaksi (otomatis di-rollback).
        User::query()
            ->where('role', 'admin')
            ->where('id', '!=', $this->admin->id)
            ->update(['role' => 'bendahara']);

        // Dipanggil langsung untuk menguji guard backend tanpa middleware role.
        $actor = $this->makeUser();
        Auth::login($actor);

        $this->assertSame(1, User::query()->where('role', 'admin')->count(), 'Test ini butuh tepat satu akun admin.');

        app(UserController::class)->destroy($this->admin);

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_role_tidak_berwenang_tidak_dapat_menghapus(): void
    {
        $user = $this->makeUser();
        $actor = $this->makeUser(['role' => 'petugas_keuangan']);

        $this->actingAs($actor)
            ->delete(route('admin.pengguna.destroy', $user))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_route_reset_password_sudah_tidak_terdaftar(): void
    {
        $this->assertSame(0, collect(app('router')->getRoutes())
            ->filter(fn ($route) => str_contains((string) $route->getName(), 'pengguna.reset-password'))
            ->count());
    }

    public function test_halaman_pengguna_menampilkan_aksi_edit_dan_hapus(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.pengguna.index'));

        $response->assertOk();
        $response->assertSee('openUserModal', false);
        $response->assertSee('openDeleteModal', false);
        $response->assertSee('Hapus Pengguna?');
        $response->assertSee('Ya, Hapus');
    }

    public function test_sidebar_manajemen_pengguna_langsung_tanpa_dropdown(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.pengguna.index'));

        $response->assertOk();
        $response->assertDontSee('data-sidebar-menu="menu-users"', false);
        $response->assertSee('href="' . route('admin.pengguna.index') . '"', false);
    }

    public function test_validasi_gagal_membuka_kembali_modal_edit(): void
    {
        $user = $this->makeUser();

        $this->actingAs($this->admin)
            ->from(route('admin.pengguna.index'))
            ->put(route('admin.pengguna.update', $user), $this->payload($user, [
                'password' => 'PasswordBaru456',
                'password_confirmation' => 'TidakSama789',
            ]))
            ->assertSessionHasErrors('password');

        $page = $this->actingAs($this->admin)->get(route('admin.pengguna.index'));

        $page->assertOk();
        $page->assertSee('id: ' . $user->id . ',', false);
        $page->assertSee('form-user-errors', false);
    }
}
