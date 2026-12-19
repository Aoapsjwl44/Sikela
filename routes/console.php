<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cek otomatis pergantian tahun ajaran:
// - Aktifkan tahun ajaran berikutnya saat masuk 1 Januari (sesuai label tahun ajaran, mis. 2027/2028 aktif mulai 2027-01-01)
// - Fallback: jika tanggal_selesai tahun aktif sudah lewat
// Idempoten: aman dijalankan berulang, tidak akan menaikkan kelas dua kali.
Schedule::command('sikela:rollover-tahun-ajaran')->dailyAt('00:10')->withoutOverlapping();
