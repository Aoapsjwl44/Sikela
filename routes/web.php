<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;

// pemanggilan controller role admin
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

// pemanggilan controller role siswa
use App\Http\Controllers\Siswa\{
    ChatbotController,
    DashboardController as SiswaDashboardController,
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('dashboard-siswa');
})->middleware(['auth', 'verified'])->name('dashboard');


// Route landing page
Route::get('/', [LandingController::class, 'home'])->name('landing.home');
Route::get('/kontak', [LandingController::class, 'contact'])->name('contact');
Route::post('/kontak', [LandingController::class, 'storeContact'])->middleware('throttle:5,10')->name('contact.store');

// Redirect kompatibilitas (Breeze / default) berdasarkan role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (! $user) {
        return redirect()->route('login');
    }

    return $user->role === 'siswa'
        ? redirect()->route('siswa.dashboard-siswa')
        : redirect()->route('admin.dashboard');
})->middleware('auth')->name('dashboard');

// Route middleware auth umum
Route::middleware('auth')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    Route::get('/chatbot/knowledge', [ChatbotController::class, 'getKnowledge']);
    Route::post('/chatbot/store', [ChatbotController::class, 'storeLog']);
});

Route::prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

        Route::prefix('tagihan')->name('tagihan.')->group(function () {
            Route::get('/bayar', [TagihanController::class, 'bayar'])->name('bayar');
            Route::get('/index', [TagihanController::class, 'index'])->name('index');
            Route::post('/store', [TagihanController::class, 'store'])->name('store');
        });

        Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    });

Route::get('/dashboard-siswa', [DashboardController::class, 'index'])->name('dashboard-siswa');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.admin.dashboard');
    })->name('dashboard');

    // Route untuk master data Siswa
    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('index');
        Route::post('/', [SiswaController::class, 'store'])->name('store');
        Route::put('/{id}', [SiswaController::class, 'update'])->name('update');
        Route::patch('/{id}', [SiswaController::class, 'update']);
        Route::delete('/{id}', [SiswaController::class, 'destroy'])->name('destroy');
    });

    // Route untuk master data Guru
    // Endpoint chatbot siswa (butuh auth; role siswa dicek di controller bila perlu)
    Route::get('/chatbot/knowledge', [ChatbotController::class, 'getKnowledge'])->name('chatbot.knowledge');
    Route::post('/chatbot/store', [ChatbotController::class, 'storeLog'])->name('chatbot.store');
});

// Route admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Master data Siswa
    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('index');
        Route::post('/', [SiswaController::class, 'store'])->name('store');
        Route::put('/{id}', [SiswaController::class, 'update'])->name('update');
        Route::patch('/{id}', [SiswaController::class, 'update']);
        Route::delete('/{id}', [SiswaController::class, 'destroy'])->name('destroy');
    });

    // Master data Guru
    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('index');
        Route::post('/', [GuruController::class, 'store'])->name('store');
        Route::put('/{id}', [GuruController::class, 'update'])->name('update');
        Route::patch('/{id}', [GuruController::class, 'update']);
        Route::delete('/{id}', [GuruController::class, 'destroy'])->name('destroy');
    });

    // Master data Kelas
    Route::prefix('kelas')->name('kelas.')->group(function () {
        Route::get('/', [KelasController::class, 'index'])->name('index');
        Route::post('/', [KelasController::class, 'store'])->name('store');
        Route::put('/{id}', [KelasController::class, 'update'])->name('update');
        Route::patch('/{id}', [KelasController::class, 'update']);
        Route::delete('/{id}', [KelasController::class, 'destroy'])->name('destroy');
    });

    // Route untuk pengaturan Chatbot Informasi Umum
    Route::get('/chatbot-informasi-umum', [ChatbotUmumController::class, 'index'])->name('chatbot_umum.index');
    Route::put('/chatbot-informasi-umum/update', [ChatbotUmumController::class, 'update'])->name('chatbot_umum.update');
    Route::post('/chatbot-informasi-umum/toggle', [ChatbotUmumController::class, 'toggleStatus'])->name('chatbot_umum.toggle');

    Route::get('/chatbot-ringkas', [DashboardChatbotController::class, 'index'])->name('chatbot_ringkas.index');
});

require __DIR__.'/auth.php';

// Route Khusus Bendahara
Route::prefix('bendahara')->name('bendahara.')->group(function () {

    // A. Dashboard
    Route::get('/dashboard', [BendaharaDashController::class, 'index'])->name('dashboard');

    // B. Jenis Tagihan
    Route::get('/tagihan/jenis', [JenisTagihanController::class, 'index'])->name('tagihan.jenis');
    Route::post('/tagihan/jenis', [JenisTagihanController::class, 'store'])->name('tagihan.jenis.store');
    Route::post('/tagihan/jenis/{id}/toggle', [JenisTagihanController::class, 'toggleStatus'])->name('tagihan.jenis.toggle');

    // C. Distribusi Tagihan
    Route::get('/tagihan/distribusi', [DistribusiTagihanController::class, 'index'])->name('tagihan.distribusi');
    Route::post('/tagihan/distribusi/store', [DistribusiTagihanController::class, 'store'])->name('tagihan.distribusi.store');

    // D & E. Transaksi (Pemasukan & Pengeluaran)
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

    // Laporan Kas Umum (/bendahara/laporan -> bendahara.laporan)
    Route::get('/laporan', [KasUmumController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/export/pdf', [KasUmumController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('/laporan/export/excel', [KasUmumController::class, 'exportExcel'])->name('laporan.export.excel');

    // F. Anggaran
    Route::prefix('anggaran')->name('anggaran.')->group(function () {
        Route::get('/', [AnggaranController::class, 'index'])->name('index');
        Route::post('/', [AnggaranController::class, 'store'])->name('store');
        Route::patch('/{id}/teruskan', [AnggaranController::class, 'teruskan'])->name('teruskan');
        Route::patch('/{id}/revisi', [AnggaranController::class, 'revisi'])->name('revisi');
    });

    // G. Diskon & Beasiswa
    Route::prefix('diskon')->name('diskon.')->group(function () {
        Route::get('/', [DiskonBeasiswaController::class, 'index'])->name('index');
        Route::post('/store', [DiskonBeasiswaController::class, 'store'])->name('store');
        Route::post('/assign', [DiskonBeasiswaController::class, 'assignToSiswa'])->name('assign');
    });

    // H. Tunggakan
    Route::prefix('tunggakan')->name('tunggakan.')->group(function () {
        Route::get('/', [TunggakanController::class, 'index'])->name('index');
        Route::put('/{id}', [TunggakanController::class, 'update'])->name('update');
        Route::delete('/{id}', [TunggakanController::class, 'destroy'])->name('destroy');
    });
});
    // Data Master - Tahun Ajaran
    Route::prefix('tahun-ajaran')->name('tahun-ajaran.')->group(function () {
        Route::get('/', [TahunAjaranController::class, 'index'])->name('index');
        Route::post('/', [TahunAjaranController::class, 'store'])->name('store');
        Route::put('/{id}', [TahunAjaranController::class, 'update'])->name('update');
        Route::patch('/{id}/activate', [TahunAjaranController::class, 'activate'])->name('activate');
        Route::delete('/{id}', [TahunAjaranController::class, 'destroy'])->name('destroy');
    });

    // Manajemen Pengguna
    Route::prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Pengaturan Chatbot Informasi Umum (route lama, tetap dipertahankan)
    Route::get('/chatbot-informasi-umum', [ChatbotUmumController::class, 'index'])->name('chatbot_umum.index');
    Route::put('/chatbot-informasi-umum/update', [ChatbotUmumController::class, 'update'])->name('chatbot_umum.update');
    Route::post('/chatbot-informasi-umum/toggle', [ChatbotUmumController::class, 'toggleStatus'])->name('chatbot_umum.toggle');
    Route::post('/chatbot-informasi-umum/knowledge', [ChatbotUmumController::class, 'storeKnowledge'])->name('chatbot_umum.knowledge.store');
    Route::put('/chatbot-informasi-umum/knowledge/{knowledge}', [ChatbotUmumController::class, 'updateKnowledge'])->name('chatbot_umum.knowledge.update');
    Route::delete('/chatbot-informasi-umum/knowledge/{knowledge}', [ChatbotUmumController::class, 'destroyKnowledge'])->name('chatbot_umum.knowledge.destroy');
    Route::post('/chatbot-informasi-umum/simulate', [ChatbotUmumController::class, 'simulate'])->name('chatbot_umum.simulate');

    // Monitoring Keuangan
    Route::get('/jenis-pembayaran', [MonitoringKeuanganController::class, 'jenisPembayaran'])->name('jenis-pembayaran.index');
    Route::get('/tunggakan', [MonitoringKeuanganController::class, 'tunggakan'])->name('tunggakan.index');
    Route::get('/transaksi', [MonitoringKeuanganController::class, 'transaksi'])->name('transaksi.index');
    Route::get('/transaksi/export', [MonitoringKeuanganController::class, 'exportTransaksi'])->name('transaksi.export');
    Route::get('/transaksi/{transaksi}', [MonitoringKeuanganController::class, 'showTransaksi'])->name('transaksi.show');

    // Pengumuman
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

    // Layanan Chatbot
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

    // Laporan
    Route::get('/laporan/keuangan', [LaporanController::class, 'keuangan'])->name('laporan.keuangan');
    Route::get('/laporan/keuangan/export', [LaporanController::class, 'exportKeuangan'])->name('laporan.keuangan.export');
    Route::get('/laporan/tunggakan', [LaporanController::class, 'tunggakan'])->name('laporan.tunggakan');
    Route::get('/laporan/tunggakan/export', [LaporanController::class, 'exportTunggakan'])->name('laporan.tunggakan.export');
    Route::get('/laporan/siswa', [LaporanController::class, 'siswa'])->name('laporan.siswa');
    Route::get('/laporan/siswa/export', [LaporanController::class, 'exportSiswa'])->name('laporan.siswa.export');

    // Log Aktivitas
    Route::get('/aktivitas', [ActivityLogController::class, 'index'])->name('aktivitas.index');
    Route::get('/aktivitas/detail/{activity}', [ActivityLogController::class, 'show'])->name('aktivitas.detail');
    Route::get('/aktivitas/pengguna', [ActivityLogController::class, 'pengguna'])->name('aktivitas.pengguna');
    Route::get('/aktivitas/keuangan', [ActivityLogController::class, 'keuangan'])->name('aktivitas.keuangan');
    Route::get('/aktivitas/master', [ActivityLogController::class, 'dataMaster'])->name('aktivitas.master');
    Route::get('/aktivitas/chatbot', [ActivityLogController::class, 'chatbot'])->name('aktivitas.chatbot');

// Route siswa
Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {

    Route::get('/dashboard-siswa', [SiswaDashboardController::class, 'index'])->name('dashboard-siswa');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

    Route::prefix('layanan')->name('layanan.')->group(function () {
        Route::get('/pengajuan', [LayananController::class, 'pengajuan'])->name('pengajuan');
        Route::get('/status', [LayananController::class, 'status'])->name('status');
    });

    Route::prefix('tagihan')->name('tagihan.')->group(function () {
        Route::get('/bayar', [TagihanController::class, 'bayar'])->name('bayar');
        Route::get('/index', [TagihanController::class, 'index'])->name('index');
        Route::post('/store', [TagihanController::class, 'store'])->name('store');
    });

    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');

    Route::get('/pengumuman', [SiswaPengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/{pengumuman}', [SiswaPengumumanController::class, 'show'])->name('pengumuman.show');
});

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
