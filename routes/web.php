<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\admin\ChatbotUmumController;
use App\Http\Controllers\admin\ChatbotKeuanganController;
use App\Http\Controllers\admin\MonitoringKeuanganController;
use App\Http\Controllers\admin\GuruController;
use App\Http\Controllers\admin\KelasController;
use App\Http\Controllers\admin\SiswaController;
use App\Http\Controllers\admin\TahunAjaranController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\admin\LandingPageController as AdminLandingPageController;
use App\Http\Controllers\admin\KontakController as AdminKontakController;
use App\Http\Controllers\admin\LaporanController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\ActivityLogController;

use App\Http\Controllers\Siswa\{
    ChatbotController,
    DashboardController,
    TagihanController,
    PembayaranController,
    ProfilController,
    KontakController
};

use App\Http\Controllers\Bendahara\{
    DashboardController as BendaharaDashController,
    KasUmumController,
    AnggaranController,
    JenisTagihanController,
    DiskonBeasiswaController,
    TunggakanController,
    DistribusiTagihanController
};

use App\Http\Controllers\PetugasKeuangan\{
    DashboardController as PKDashboardController,
    PembayaranController as PKPembayaranController,
    TunggakanController as PKTunggakanController,
    ProfilController as PKProfilController,
    KuitansiController,
    RekapController
};

Route::get('/', function () {
    return view('welcome');
})->name('landing.home');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if (! $user) {
        return redirect()->route('login');
    }

    return $user->role === 'siswa'
        ? redirect()->route('siswa.dashboard-siswa')
        : redirect()->route('admin.dashboard');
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

Route::prefix('siswa')
    ->name('siswa.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
        Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

        Route::prefix('tagihan')->name('tagihan.')->group(function () {
            Route::get('/bayar', [TagihanController::class, 'bayar'])
                ->name('bayar');
            Route::get('/index', [TagihanController::class, 'index'])
                ->name('index');
            Route::post('/store', [TagihanController::class, 'store'])
                ->name('store');
        });
        
        Route::get('/dashboard-siswa', [DashboardController::class, 'index'])->name('dashboard-siswa');
    });


    
    
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('index');
        Route::post('/', [SiswaController::class, 'store'])->name('store');
        Route::put('/{id}', [SiswaController::class, 'update'])->name('update');
        Route::patch('/{id}', [SiswaController::class, 'update']);
        Route::delete('/{id}', [SiswaController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('index');
        Route::post('/', [GuruController::class, 'store'])->name('store');
        Route::put('/{id}', [GuruController::class, 'update'])->name('update');
        Route::patch('/{id}', [GuruController::class, 'update']);
        Route::delete('/{id}', [GuruController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('kelas')->name('kelas.')->group(function () {
        Route::get('/', [KelasController::class, 'index'])->name('index');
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

    Route::prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    Route::get('/jenis-pembayaran', [MonitoringKeuanganController::class, 'jenisPembayaran'])->name('jenis-pembayaran.index');
    Route::get('/tunggakan', [MonitoringKeuanganController::class, 'tunggakan'])->name('tunggakan.index');
    Route::get('/transaksi', [MonitoringKeuanganController::class, 'transaksi'])->name('transaksi.index');
    Route::get('/transaksi/export', [MonitoringKeuanganController::class, 'exportTransaksi'])->name('transaksi.export');
    Route::get('/transaksi/{transaksi}', [MonitoringKeuanganController::class, 'showTransaksi'])->name('transaksi.show');

    Route::get('/pengumuman', [AdminPengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/pengumuman', [AdminPengumumanController::class, 'store'])->name('pengumuman.store');
    Route::get('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'show'])->name('pengumuman.show');
    Route::put('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'destroy'])->name('pengumuman.destroy');

    Route::get('/landing-page', [AdminLandingPageController::class, 'index'])->name('landing-page.index');
    Route::put('/landing-page', [AdminLandingPageController::class, 'update'])->name('landing-page.update');

    Route::get('/kontak-wa', [AdminKontakController::class, 'index'])->name('kontak-wa.index');
    Route::put('/kontak-wa/pengaturan', [AdminKontakController::class, 'updateSettings'])->name('kontak-wa.settings.update');
    Route::get('/kontak-wa/pesan/{contactMessage}', [AdminKontakController::class, 'show'])->name('kontak-wa.show');
    Route::put('/kontak-wa/pesan/{contactMessage}/status', [AdminKontakController::class, 'updateStatus'])->name('kontak-wa.status');
    Route::delete('/kontak-wa/pesan/{contactMessage}', [AdminKontakController::class, 'destroy'])->name('kontak-wa.destroy');

    Route::prefix('chatbot')->name('chatbot.')->group(function () {
        Route::get('/umum', [ChatbotUmumController::class, 'index'])->name('umum');
        Route::get('/keuangan', [ChatbotKeuanganController::class, 'index'])->name('keuangan');
        Route::put('/keuangan/update', [ChatbotKeuanganController::class, 'update'])->name('keuangan.update');
        Route::post('/keuangan/toggle', [ChatbotKeuanganController::class, 'toggleStatus'])->name('keuangan.toggle');
        Route::post('/keuangan/knowledge', [ChatbotKeuanganController::class, 'storeKnowledge'])->name('keuangan.knowledge.store');
        Route::put('/keuangan/knowledge/{knowledge}', [ChatbotKeuanganController::class, 'updateKnowledge'])->name('keuangan.knowledge.update');
        Route::delete('/keuangan/knowledge/{knowledge}', [ChatbotKeuanganController::class, 'destroyKnowledge'])->name('keuangan.knowledge.destroy');
        Route::post('/keuangan/simulate', [ChatbotKeuanganController::class, 'simulate'])->name('keuangan.simulate');
    });

    Route::get('/laporan/keuangan', [LaporanController::class, 'keuangan'])->name('laporan.keuangan');
    Route::get('/laporan/keuangan/export', [LaporanController::class, 'exportKeuangan'])->name('laporan.keuangan.export');
    Route::get('/laporan/tunggakan', [LaporanController::class, 'tunggakan'])->name('laporan.tunggakan');
    Route::get('/laporan/tunggakan/export', [LaporanController::class, 'exportTunggakan'])->name('laporan.tunggakan.export');
    Route::get('/laporan/siswa', [LaporanController::class, 'siswa'])->name('laporan.siswa');
    Route::get('/laporan/siswa/export', [LaporanController::class, 'exportSiswa'])->name('laporan.siswa.export');

    Route::get('/aktivitas', [ActivityLogController::class, 'index'])->name('aktivitas.index');
    Route::get('/aktivitas/detail/{activity}', [ActivityLogController::class, 'show'])->name('aktivitas.detail');
    Route::get('/aktivitas/pengguna', [ActivityLogController::class, 'pengguna'])->name('aktivitas.pengguna');
    Route::get('/aktivitas/keuangan', [ActivityLogController::class, 'keuangan'])->name('aktivitas.keuangan');
    Route::get('/aktivitas/master', [ActivityLogController::class, 'dataMaster'])->name('aktivitas.master');
    Route::get('/aktivitas/chatbot', [ActivityLogController::class, 'chatbot'])->name('aktivitas.chatbot');
});

Route::prefix('bendahara')->name('bendahara.')->group(function () {
    Route::get('/dashboard', [BendaharaDashController::class, 'index'])->name('dashboard');

    Route::get('/tagihan/jenis', [JenisTagihanController::class, 'index'])->name('tagihan.jenis');
    Route::post('/tagihan/jenis', [JenisTagihanController::class, 'store'])->name('tagihan.jenis.store');
    Route::post('/tagihan/jenis/{id}/toggle', [JenisTagihanController::class, 'toggleStatus'])->name('tagihan.jenis.toggle');

    Route::get('/tagihan/distribusi', [DistribusiTagihanController::class, 'index'])->name('tagihan.distribusi');
    Route::post('/tagihan/distribusi/store', [DistribusiTagihanController::class, 'store'])->name('tagihan.distribusi.store');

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

    Route::get('/laporan', [KasUmumController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/export/pdf', [KasUmumController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('/laporan/export/excel', [KasUmumController::class, 'exportExcel'])->name('laporan.export.excel');

    Route::prefix('anggaran')->name('anggaran.')->group(function () {
        Route::get('/', [AnggaranController::class, 'index'])->name('index');
        Route::post('/', [AnggaranController::class, 'store'])->name('store');
        Route::patch('/{id}/teruskan', [AnggaranController::class, 'teruskan'])->name('teruskan');
        Route::patch('/{id}/revisi', [AnggaranController::class, 'revisi'])->name('revisi');
    });

    Route::prefix('diskon')->name('diskon.')->group(function () {
        Route::get('/', [DiskonBeasiswaController::class, 'index'])->name('index');
        Route::post('/store', [DiskonBeasiswaController::class, 'store'])->name('store');
        Route::post('/assign', [DiskonBeasiswaController::class, 'assignToSiswa'])->name('assign');
    });

    Route::prefix('tunggakan')->name('tunggakan.')->group(function () {
        Route::get('/', [TunggakanController::class, 'index'])->name('index');
        Route::put('/{id}', [TunggakanController::class, 'update'])->name('update');
        Route::delete('/{id}', [TunggakanController::class, 'destroy'])->name('destroy');
    });


});
    Route::prefix('petugas-keuangan')->name('petugas-keuangan.')->group(function () {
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

require __DIR__.'/auth.php';
require __DIR__.'/auth.php';

// LANDING PAGE ROUTES
// Halaman Utama Profil Sekolah
Route::get('/', [LandingController::class, 'index'])->name('home');

// Proses Kirim Pesan dari Form Hubungi Kami
Route::post('/kontak', [LandingController::class, 'storeContact'])->name('contact.store');

// Route dummy/tujuan tombol Login (bisa diganti sesuai halaman login yang Anda pakai)
Route::get('/login', function () {
    return 'Halaman Login SIAKAD';
})->name('login');
