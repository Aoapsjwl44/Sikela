<?php

use App\Http\Controllers\ProfileController;
<<<<<<< HEAD
use App\Http\Controllers\Siswa\{
    ChatbotController,
    DashboardController,
    TagihanController,
    PembayaranController,
    LayananController,
    PengaduanController,
    ProfilController
};
=======

// pemanggilan controller role admin
use App\Http\Controllers\admin\ChatbotUmumController;
use App\Http\Controllers\admin\DashboardChatbotController;
use App\Http\Controllers\admin\GuruController;
use App\Http\Controllers\admin\KelasController;
use App\Http\Controllers\admin\SiswaController;
>>>>>>> 3f50351 (admin update)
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

<<<<<<< HEAD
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
=======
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
>>>>>>> 3f50351 (admin update)
