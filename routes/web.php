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
use App\Http\Controllers\admin\PenggunaController;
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

// pemanggilan controller role bendahara
use App\Http\Controllers\Bendahara\{
    DashboardController as BendaharaDashController,
    KasUmumController,
    AnggaranController,
    JenisTagihanController,
    DiskonBeasiswaController,
    TunggakanController,
    DistribusiTagihanController
};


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

Route::get('/dashboard-siswa', [SiswaDashboardController::class, 'index'])->name('dashboard-siswa');


// Route admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Master data Siswa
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

    // Master data Guru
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

    // Master data Kelas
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
        Route::get('/', [PenggunaController::class, 'index'])->name('index');
        Route::get('/export/excel', [PenggunaController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [PenggunaController::class, 'exportPdf'])->name('export.pdf');
        Route::post('/', [PenggunaController::class, 'store'])->name('store');
        Route::put('/{user}', [PenggunaController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle-status', [PenggunaController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{user}', [PenggunaController::class, 'destroy'])->name('destroy');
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

    // Pengumuman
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

// Route siswa
Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {

    Route::get('/dashboard-siswa', [SiswaDashboardController::class, 'index'])->name('dashboard-siswa');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

    Route::prefix('layanan')->name('layanan.')->group(function () {
        // TODO(route-broken): class missing, commented to unblock route:list
        // Route::get('/pengajuan', [LayananController::class, 'pengajuan'])->name('pengajuan');
        // Route::get('/status', [LayananController::class, 'status'])->name('status');
    });

    Route::prefix('tagihan')->name('tagihan.')->group(function () {
        Route::get('/bayar', [TagihanController::class, 'bayar'])->name('bayar');
        Route::get('/index', [TagihanController::class, 'index'])->name('index');
        Route::post('/store', [TagihanController::class, 'store'])->name('store');
    });

    // TODO(route-broken): class missing, commented to unblock route:list
    // Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');

    // Route::get('/pengumuman', [SiswaPengumumanController::class, 'index'])->name('pengumuman.index');
    // Route::get('/pengumuman/{pengumuman}', [SiswaPengumumanController::class, 'show'])->name('pengumuman.show');
});

require __DIR__.'/auth.php';
