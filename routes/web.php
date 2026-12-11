<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\{
    ChatbotController,
    DashboardController,
    TagihanController,
    PembayaranController,
    LayananController,
    PengaduanController,
    ProfilController,
    KontakController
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
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

        // tambahkan route tagihan
        Route::prefix('tagihan')->name('tagihan.')->group(function () {
            Route::get('/bayar', [TagihanController::class, 'bayar'])->name('bayar');
            Route::get('/index', [TagihanController::class, 'index'])->name('index');
            Route::post('/store', [TagihanController::class, 'store'])->name('store');
        });

        Route::get ('/kontak', [KontakController::class, 'index'])->name('kontak.index');

        // route pembayaran
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

        });

        Route::get('/dashboard-siswa', [DashboardController::class, 'index'])->name('dashboard-siswa');

require __DIR__.'/auth.php';