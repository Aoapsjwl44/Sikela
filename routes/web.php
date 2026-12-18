<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ChatbotLandingController;

// Admin Controllers
use App\Http\Controllers\admin\ActivityLogController;
use App\Http\Controllers\admin\ChatbotKeuanganController;
use App\Http\Controllers\admin\ChatbotUmumController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\GuruController;
use App\Http\Controllers\admin\KelasController;
use App\Http\Controllers\admin\KontakController as AdminKontakController;
use App\Http\Controllers\admin\LandingPageController as AdminLandingPageController;
use App\Http\Controllers\admin\LaporanController;
use App\Http\Controllers\admin\MonitoringKeuanganController;
use App\Http\Controllers\admin\PenggunaController;
use App\Http\Controllers\admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\admin\SiswaController;
use App\Http\Controllers\admin\TahunAjaranController;
use App\Http\Controllers\admin\TingkatKelasController;

// Bendahara Controllers
use App\Http\Controllers\Bendahara\AnggaranController;
use App\Http\Controllers\Bendahara\DashboardController as BendaharaDashController;
use App\Http\Controllers\Bendahara\DiskonBeasiswaController;
use App\Http\Controllers\Bendahara\DistribusiTagihanController;
use App\Http\Controllers\Bendahara\JenisTagihanController;
use App\Http\Controllers\Bendahara\KasUmumController;
use App\Http\Controllers\Bendahara\TunggakanController;

// Petugas Keuangan Controllers
use App\Http\Controllers\PetugasKeuangan\DashboardController as PKDashboardController;
use App\Http\Controllers\PetugasKeuangan\PembayaranController as PKPembayaranController;
use App\Http\Controllers\PetugasKeuangan\TunggakanController as PKTunggakanController;
use App\Http\Controllers\PetugasKeuangan\ProfilController as PKProfilController;
use App\Http\Controllers\PetugasKeuangan\KuitansiController;
use App\Http\Controllers\PetugasKeuangan\RekapController;

// Siswa Controllers
use App\Http\Controllers\Siswa\ChatbotController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\KontakController as SiswaKontakController;
use App\Http\Controllers\Siswa\PembayaranController;
use App\Http\Controllers\Siswa\PengumumanController as SiswaPengumumanController;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\TagihanController;

/*
|--------------------------------------------------------------------------
| 1. Publik / Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing.home');
Route::get('/kontak', [LandingController::class, 'contact'])->name('contact');
Route::post('/kontak', [LandingController::class, 'storeContact'])->name('contact.store');
Route::post('/ask', [ChatbotLandingController::class, 'ask'])->name('landing.chatbot.ask');

/*
|--------------------------------------------------------------------------
| 2. Autentikasi Breeze & Redirect Dashboard Sesuai Role
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'bendahara' => redirect()->route('bendahara.dashboard'),
        'petugas-keuangan' => redirect()->route('petugas-keuangan.dashboard'),
        'siswa' => redirect()->route('siswa.dashboard-siswa'),
        default => abort(403, 'Role pengguna tidak dikenali.'),
    };
})->middleware('auth')->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    Route::get('/chatbot/knowledge', [ChatbotController::class, 'getKnowledge'])->name('chatbot.knowledge');
    Route::post('/chatbot/store', [ChatbotController::class, 'storeLog'])->name('chatbot.store');
});





/*
|--------------------------------------------------------------------------
| 3. Role: Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Data Master
        Route::prefix('siswa')->name('siswa.')->group(function () {
            Route::get('/', [SiswaController::class, 'index'])->name('index');
            Route::get('/export/excel', [SiswaController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [SiswaController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/template-import', [SiswaController::class, 'downloadTemplate'])->name('template');
            Route::post('/import', [SiswaController::class, 'import'])->name('import');
            Route::post('/', [SiswaController::class, 'store'])->name('store');
            Route::put('/{id}', [SiswaController::class, 'update'])->name('update');
            Route::patch('/{id}', [SiswaController::class, 'update']);
            Route::delete('/{id}', [SiswaController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('guru')->name('guru.')->group(function () {
            Route::get('/', [GuruController::class, 'index'])->name('index');
            Route::get('/export/excel', [GuruController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [GuruController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/template-import', [GuruController::class, 'downloadTemplate'])->name('template');
            Route::post('/import', [GuruController::class, 'import'])->name('import');
            Route::post('/', [GuruController::class, 'store'])->name('store');
            Route::put('/{id}', [GuruController::class, 'update'])->name('update');
            Route::patch('/{id}', [GuruController::class, 'update']);
            Route::delete('/{id}', [GuruController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('kelas')->name('kelas.')->group(function () {
            Route::get('/', [KelasController::class, 'index'])->name('index');
            Route::get('/export/excel', [KelasController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [KelasController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/template-import', [KelasController::class, 'downloadTemplate'])->name('template');
            Route::post('/import', [KelasController::class, 'import'])->name('import');
            Route::post('/', [KelasController::class, 'store'])->name('store');
            Route::put('/{id}', [KelasController::class, 'update'])->name('update');
            Route::patch('/{id}', [KelasController::class, 'update']);
            Route::delete('/{id}', [KelasController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('tahun-ajaran')->name('tahun-ajaran.')->group(function () {
            Route::get('/', [TahunAjaranController::class, 'index'])->name('index');
            Route::post('/', [TahunAjaranController::class, 'store'])->name('store');
            Route::put('/{id}', [TahunAjaranController::class, 'update'])->name('update');
            Route::patch('/{id}/activate', [TahunAjaranController::class, 'activate'])->name('activate');
            Route::delete('/{id}', [TahunAjaranController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('tingkat-kelas')->name('tingkat-kelas.')->group(function () {
            Route::get('/', [TingkatKelasController::class, 'index'])->name('index');
            Route::post('/', [TingkatKelasController::class, 'store'])->name('store');
            Route::put('/{id}', [TingkatKelasController::class, 'update'])->name('update');
            Route::delete('/{id}', [TingkatKelasController::class, 'destroy'])->name('destroy');
        });

        // Manajemen Pengguna
        Route::prefix('pengguna')->name('pengguna.')->group(function () {
            Route::get('/', [PenggunaController::class, 'index'])->name('index');
            Route::get('/export/excel', [PenggunaController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [PenggunaController::class, 'exportPdf'])->name('export.pdf');
            Route::post('/', [PenggunaController::class, 'store'])->name('store');
            Route::put('/{user}', [PenggunaController::class, 'update'])->name('update');
            Route::patch('/{user}/toggle-status', [PenggunaController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{user}', [PenggunaController::class, 'destroy'])->name('destroy');
        });

        // Monitoring Keuangan
        Route::get('/jenis-pembayaran', [MonitoringKeuanganController::class, 'jenisPembayaran'])->name('jenis-pembayaran.index');
        Route::get('/jenis-pembayaran/export/excel', [MonitoringKeuanganController::class, 'exportJenisPembayaranExcel'])->name('jenis-pembayaran.export.excel');
        Route::get('/jenis-pembayaran/export/pdf', [MonitoringKeuanganController::class, 'exportJenisPembayaranPdf'])->name('jenis-pembayaran.export.pdf');

        Route::get('/tunggakan', [MonitoringKeuanganController::class, 'tunggakan'])->name('tunggakan.index');
        Route::get('/tunggakan/export/excel', [MonitoringKeuanganController::class, 'exportTunggakanExcel'])->name('tunggakan.export.excel');
        Route::get('/tunggakan/export/pdf', [MonitoringKeuanganController::class, 'exportTunggakanPdf'])->name('tunggakan.export.pdf');

        Route::get('/transaksi', [MonitoringKeuanganController::class, 'transaksi'])->name('transaksi.index');
        Route::get('/transaksi/export', [MonitoringKeuanganController::class, 'exportTransaksi'])->name('transaksi.export');
        Route::get('/transaksi/export/excel', [MonitoringKeuanganController::class, 'exportTransaksiExcel'])->name('transaksi.export.excel');
        Route::get('/transaksi/export/pdf', [MonitoringKeuanganController::class, 'exportTransaksiPdf'])->name('transaksi.export.pdf');
        Route::get('/transaksi/{transaksi}', [MonitoringKeuanganController::class, 'showTransaksi'])->name('transaksi.show');

        // Pengumuman, Landing Page & Kontak WA
        Route::get('/pengumuman', [AdminPengumumanController::class, 'index'])->name('pengumuman.index');
        Route::get('/pengumuman/export/excel', [AdminPengumumanController::class, 'exportExcel'])->name('pengumuman.export.excel');
        Route::get('/pengumuman/export/pdf', [AdminPengumumanController::class, 'exportPdf'])->name('pengumuman.export.pdf');
        Route::post('/pengumuman', [AdminPengumumanController::class, 'store'])->name('pengumuman.store');
        Route::get('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'show'])->name('pengumuman.show');
        Route::put('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'update'])->name('pengumuman.update');
        Route::delete('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'destroy'])->name('pengumuman.destroy');

        Route::get('/landing-page', [AdminLandingPageController::class, 'index'])->name('landing-page.index');
        Route::put('/landing-page', [AdminLandingPageController::class, 'update'])->name('landing-page.update');

        Route::get('/kontak-wa', [AdminKontakController::class, 'index'])->name('kontak-wa.index');
        Route::get('/kontak-wa/export/excel', [AdminKontakController::class, 'exportExcel'])->name('kontak-wa.export.excel');
        Route::get('/kontak-wa/export/pdf', [AdminKontakController::class, 'exportPdf'])->name('kontak-wa.export.pdf');
        Route::put('/kontak-wa/pengaturan', [AdminKontakController::class, 'updateSettings'])->name('kontak-wa.settings.update');
        Route::get('/kontak-wa/pesan/{contactMessage}', [AdminKontakController::class, 'show'])->name('kontak-wa.show');
        Route::put('/kontak-wa/pesan/{contactMessage}/status', [AdminKontakController::class, 'updateStatus'])->name('kontak-wa.status');
        Route::delete('/kontak-wa/pesan/{contactMessage}', [AdminKontakController::class, 'destroy'])->name('kontak-wa.destroy');

        // Layanan Chatbot
        Route::get('/chatbot-informasi-umum', [ChatbotUmumController::class, 'index'])->name('chatbot_umum.index');
        Route::put('/chatbot-informasi-umum/update', [ChatbotUmumController::class, 'update'])->name('chatbot_umum.update');
        Route::post('/chatbot-informasi-umum/toggle', [ChatbotUmumController::class, 'toggleStatus'])->name('chatbot_umum.toggle');
        Route::post('/chatbot-informasi-umum/knowledge', [ChatbotUmumController::class, 'storeKnowledge'])->name('chatbot_umum.knowledge.store');
        Route::put('/chatbot-informasi-umum/knowledge/{knowledge}', [ChatbotUmumController::class, 'updateKnowledge'])->name('chatbot_umum.knowledge.update');
        Route::delete('/chatbot-informasi-umum/knowledge/{knowledge}', [ChatbotUmumController::class, 'destroyKnowledge'])->name('chatbot_umum.knowledge.destroy');
        Route::post('/chatbot-informasi-umum/simulate', [ChatbotUmumController::class, 'simulate'])->name('chatbot_umum.simulate');

        Route::prefix('chatbot')->name('chatbot.')->group(function () {
            Route::get('/umum', [ChatbotUmumController::class, 'index'])->name('umum');
            Route::put('/umum/update', [ChatbotUmumController::class, 'update'])->name('umum.update');
            Route::post('/umum/toggle', [ChatbotUmumController::class, 'toggleStatus'])->name('umum.toggle');
            Route::post('/umum/knowledge', [ChatbotUmumController::class, 'storeKnowledge'])->name('umum.knowledge.store');
            Route::put('/umum/knowledge/{knowledge}', [ChatbotUmumController::class, 'updateKnowledge'])->name('umum.knowledge.update');
            Route::delete('/umum/knowledge/{knowledge}', [ChatbotUmumController::class, 'destroyKnowledge'])->name('umum.knowledge.destroy');
            Route::post('/umum/simulate', [ChatbotUmumController::class, 'simulate'])->name('umum.simulate');

            Route::get('/keuangan', [ChatbotKeuanganController::class, 'index'])->name('keuangan');
            Route::put('/keuangan/update', [ChatbotKeuanganController::class, 'update'])->name('keuangan.update');
            Route::post('/keuangan/toggle', [ChatbotKeuanganController::class, 'toggleStatus'])->name('keuangan.toggle');
            Route::post('/keuangan/knowledge', [ChatbotKeuanganController::class, 'storeKnowledge'])->name('keuangan.knowledge.store');
            Route::put('/keuangan/knowledge/{knowledge}', [ChatbotKeuanganController::class, 'updateKnowledge'])->name('keuangan.knowledge.update');
            Route::delete('/keuangan/knowledge/{knowledge}', [ChatbotKeuanganController::class, 'destroyKnowledge'])->name('keuangan.knowledge.destroy');
            Route::post('/keuangan/simulate', [ChatbotKeuanganController::class, 'simulate'])->name('keuangan.simulate');
        });

        // Laporan
        Route::get('/laporan/keuangan', [LaporanController::class, 'keuangan'])->name('laporan.keuangan');
        Route::get('/laporan/keuangan/export', [LaporanController::class, 'exportKeuangan'])->name('laporan.keuangan.export');
        Route::get('/laporan/keuangan/export/excel', [LaporanController::class, 'exportKeuanganExcel'])->name('laporan.keuangan.export.excel');
        Route::get('/laporan/keuangan/export/pdf', [LaporanController::class, 'exportKeuanganPdf'])->name('laporan.keuangan.export.pdf');

        Route::get('/laporan/tunggakan', [LaporanController::class, 'tunggakan'])->name('laporan.tunggakan');
        Route::get('/laporan/tunggakan/export', [LaporanController::class, 'exportTunggakan'])->name('laporan.tunggakan.export');
        Route::get('/laporan/tunggakan/export/excel', [LaporanController::class, 'exportTunggakanExcel'])->name('laporan.tunggakan.export.excel');
        Route::get('/laporan/tunggakan/export/pdf', [LaporanController::class, 'exportTunggakanPdf'])->name('laporan.tunggakan.export.pdf');

        Route::get('/laporan/siswa', [LaporanController::class, 'siswa'])->name('laporan.siswa');
        Route::get('/laporan/siswa/export', [LaporanController::class, 'exportSiswa'])->name('laporan.siswa.export');
        Route::get('/laporan/siswa/export/excel', [LaporanController::class, 'exportSiswaExcel'])->name('laporan.siswa.export.excel');
        Route::get('/laporan/siswa/export/pdf', [LaporanController::class, 'exportSiswaPdf'])->name('laporan.siswa.export.pdf');

        // Log Aktivitas
        Route::prefix('aktivitas')->name('aktivitas.')->controller(ActivityLogController::class)->group(function () {
            Route::get('/detail/{activity}', 'show')->name('detail');

            Route::get('/pengguna', 'pengguna')->name('pengguna');
            Route::get('/pengguna/export/excel', 'exportPenggunaExcel')->name('pengguna.export.excel');
            Route::get('/pengguna/export/pdf', 'exportPenggunaPdf')->name('pengguna.export.pdf');

            Route::get('/keuangan', 'keuangan')->name('keuangan');
            Route::get('/keuangan/export/excel', 'exportKeuanganExcel')->name('keuangan.export.excel');
            Route::get('/keuangan/export/pdf', 'exportKeuanganPdf')->name('keuangan.export.pdf');

            Route::get('/master', 'dataMaster')->name('master');
            Route::get('/master/export/excel', 'exportMasterExcel')->name('master.export.excel');
            Route::get('/master/export/pdf', 'exportMasterPdf')->name('master.export.pdf');

            Route::get('/chatbot', 'chatbot')->name('chatbot');
            Route::get('/chatbot/export/excel', 'exportChatbotExcel')->name('chatbot.export.excel');
            Route::get('/chatbot/export/pdf', 'exportChatbotPdf')->name('chatbot.export.pdf');
        });
    });

/*
|--------------------------------------------------------------------------
| 4. Role: Bendahara
|--------------------------------------------------------------------------
*/
Route::prefix('bendahara')
    ->name('bendahara.')
    ->middleware(['auth', 'role:bendahara'])
    ->group(function () {
        Route::get('/dashboard', [BendaharaDashController::class, 'index'])->name('dashboard');

        // Jenis & Distribusi Tagihan
        Route::get('/tagihan/jenis', [JenisTagihanController::class, 'index'])->name('tagihan.jenis');
        Route::post('/tagihan/jenis', [JenisTagihanController::class, 'store'])->name('tagihan.jenis.store');
        Route::post('/tagihan/jenis/{id}/toggle', [JenisTagihanController::class, 'toggleStatus'])->name('tagihan.jenis.toggle');

        Route::get('/tagihan/distribusi', [DistribusiTagihanController::class, 'index'])->name('tagihan.distribusi');
        Route::post('/tagihan/distribusi/store', [DistribusiTagihanController::class, 'store'])->name('tagihan.distribusi.store');

        // Transaksi Pemasukan & Pengeluaran
        Route::prefix('transaksi')->name('transaksi.')->group(function () {
            Route::get('/pemasukan', [KasUmumController::class, 'pemasukan'])->name('pemasukan');
            Route::post('/pemasukan/store', [KasUmumController::class, 'storePemasukan'])->name('pemasukan.store');
            Route::put('/pemasukan/{transaksi}', [KasUmumController::class, 'updatePemasukan'])->name('pemasukan.update');
            Route::delete('/pemasukan/{transaksi}', [KasUmumController::class, 'deletePemasukan'])->name('pemasukan.delete');

            Route::get('/pengeluaran', [KasUmumController::class, 'pengeluaran'])->name('pengeluaran');
            Route::post('/pengeluaran/store', [KasUmumController::class, 'storePengeluaran'])->name('pengeluaran.store');
            Route::put('/pengeluaran/{transaksi}', [KasUmumController::class, 'updatePengeluaran'])->name('pengeluaran.update');
            Route::delete('/pengeluaran/{transaksi}', [KasUmumController::class, 'deletePengeluaran'])->name('pengeluaran.delete');
        });

        // Laporan Kas Umum
        Route::get('/laporan', [KasUmumController::class, 'laporan'])->name('laporan');
        Route::get('/laporan/export/pdf', [KasUmumController::class, 'exportPdf'])->name('laporan.export.pdf');
        Route::get('/laporan/export/excel', [KasUmumController::class, 'exportExcel'])->name('laporan.export.excel');

        // Anggaran
        Route::prefix('anggaran')->name('anggaran.')->group(function () {
            Route::get('/', [AnggaranController::class, 'index'])->name('index');
            Route::post('/', [AnggaranController::class, 'store'])->name('store');
            Route::patch('/{id}/teruskan', [AnggaranController::class, 'teruskan'])->name('teruskan');
            Route::patch('/{id}/revisi', [AnggaranController::class, 'revisi'])->name('revisi');
        });

        // Diskon & Beasiswa
        Route::prefix('diskon')->name('diskon.')->group(function () {
            Route::get('/', [DiskonBeasiswaController::class, 'index'])->name('index');
            Route::post('/store', [DiskonBeasiswaController::class, 'store'])->name('store');
            Route::post('/assign', [DiskonBeasiswaController::class, 'assignToSiswa'])->name('assign');
        });

        // Tunggakan
        Route::prefix('tunggakan')->name('tunggakan.')->group(function () {
            Route::get('/', [TunggakanController::class, 'index'])->name('index');
            Route::put('/{id}', [TunggakanController::class, 'update'])->name('update');
            Route::delete('/{id}', [TunggakanController::class, 'destroy'])->name('destroy');
        });
    });

/*
|--------------------------------------------------------------------------
| 5. Role: Petugas Keuangan
|--------------------------------------------------------------------------
*/
Route::prefix('petugas-keuangan')
    ->name('petugas-keuangan.')
    ->middleware(['auth', 'role:petugas_keuangan'])
    ->group(function () {
        Route::get('/dashboard', [PKDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pembayaran', [PKPembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran/store', [PKPembayaranController::class, 'store'])->name('pembayaran.store');
        Route::get('/pembayaran/create', [PKPembayaranController::class, 'create'])->name('pembayaran.create');

        Route::get('/tunggakan', [PKTunggakanController::class, 'index'])->name('tunggakan');

        Route::get('/rekapitulasi', [RekapController::class, 'index'])->name('rekapitulasi');

        Route::get('/kuitansi', [KuitansiController::class, 'index'])->name('kuitansi.index');
        Route::get('/kuitansi/{id}', [KuitansiController::class, 'show'])->name('kuitansi.show');

        Route::get('/profil', [PKProfilController::class, 'index'])->name('profil.index');
        Route::put('/profil', [PKProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [PKProfilController::class, 'updatePassword'])->name('profil.password');
    });

/*
|--------------------------------------------------------------------------
| 6. Role: Siswa
|--------------------------------------------------------------------------
*/
Route::prefix('siswa')
    ->name('siswa.')
    ->middleware(['auth', 'role:siswa'])
    ->group(function () {
        Route::get('/dashboard-siswa', [SiswaDashboardController::class, 'index'])->name('dashboard-siswa');

        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
        Route::get('/kontak', [SiswaKontakController::class, 'index'])->name('kontak.index');
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('/pengumuman', [SiswaPengumumanController::class, 'index'])->name('pengumuman.index');

        Route::prefix('tagihan')->name('tagihan.')->group(function () {
            Route::get('/', [TagihanController::class, 'index'])->name('index');
            Route::get('/bayar', [TagihanController::class, 'bayar'])->name('bayar');
            Route::post('/store', [TagihanController::class, 'store'])->name('store');
        });
    });

require __DIR__.'/auth.php';