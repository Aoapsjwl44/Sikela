<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\{
    ChatbotController,
    DashboardController,
    TagihanController,
    PembayaranController,
    ProfilController,
    KontakController
};
use App\Http\Controllers\admin\{
    ChatbotUmumController,
    DashboardChatbotController,
    GuruController,
    KelasController,
    SiswaController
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
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('dashboard-siswa');
})->middleware(['auth', 'verified'])->name('dashboard');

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
    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('index');
        Route::post('/', [GuruController::class, 'store'])->name('store');
        Route::put('/{id}', [GuruController::class, 'update'])->name('update');
        Route::patch('/{id}', [GuruController::class, 'update']);
        Route::delete('/{id}', [GuruController::class, 'destroy'])->name('destroy');
    });

    // Route untuk master data Kelas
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