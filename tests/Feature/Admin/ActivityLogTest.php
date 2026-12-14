<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::query()->where('role', 'admin')->firstOrFail();
    }

    public function test_lima_halaman_aktivitas_dapat_dibuka(): void
    {
        $routes = [
            'admin.aktivitas.index',
            'admin.aktivitas.pengguna',
            'admin.aktivitas.keuangan',
            'admin.aktivitas.master',
            'admin.aktivitas.chatbot',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($this->admin)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_filter_kategori_dan_detail_bekerja(): void
    {
        $log = ActivityLog::create([
            'user_id' => $this->admin->id,
            'category' => 'pengguna',
            'action' => 'create',
            'description' => 'Pengujian pencatatan pengguna',
            'metadata' => ['status' => 'aktif'],
            'ip_address' => '127.0.0.1',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.aktivitas.index', ['category' => 'pengguna', 'q' => 'Pengujian']))
            ->assertOk()
            ->assertSee('Pengujian pencatatan pengguna');

        $this->actingAs($this->admin)
            ->get(route('admin.aktivitas.detail', $log))
            ->assertOk()
            ->assertJsonPath('description', 'Pengujian pencatatan pengguna');
    }

    public function test_halaman_pengguna_tidak_mencampur_kategori_lain(): void
    {
        ActivityLog::create([
            'user_id' => $this->admin->id,
            'category' => 'keuangan',
            'action' => 'create',
            'description' => 'Aktivitas harus tidak muncul pada halaman pengguna',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.aktivitas.pengguna'))
            ->assertOk()
            ->assertDontSee('Aktivitas harus tidak muncul pada halaman pengguna');
    }
}
