<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\{
    ChatbotController,
    DashboardController,
    TagihanController,
    PembayaranController,
    LayananController,
    PengaduanController,
    ProfilController
};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/', fn() => view('welcome'));

Route::middleware('auth')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

Route::middleware(['auth'])->group(function () {
    Route::get('/chatbot/knowledge', [ChatbotController::class, 'getKnowledge']);
    Route::post('/chatbot/store', [ChatbotController::class, 'storeLog']);
});
});

Route::prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/riwayat', [PembayaranController::class, 'index'])->name('pembayaran.riwayat');
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
        
        // Tambahkan route untuk halaman pengajuan layanan dan status layanan
        Route::prefix('layanan')->name('layanan.')->group(function () {
            Route::get('/pengajuan', [LayananController::class, 'pengajuan'])->name('pengajuan');
            Route::get('/status', [LayananController::class, 'status'])->name('status');
        });

        // tambahkan route tagihan
        Route::prefix('tagihan')->name('tagihan.')->group(function () {
            Route::get('/bayar', [TagihanController::class, 'bayar'])->name('bayar');
            Route::get('/index', [TagihanController::class, 'index'])->name('index');
            Route::post('/store', [TagihanController::class, 'store'])->name('store');
        });

        // route pembayaran
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

        // route pengaduan
        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');

        });

        Route::get('/dashboard-siswa', [DashboardController::class, 'index'])->name('dashboard-siswa');

require __DIR__.'/auth.php';