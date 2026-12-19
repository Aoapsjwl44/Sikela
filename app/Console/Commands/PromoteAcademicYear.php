<?php

namespace App\Console\Commands;

use App\Models\TahunAjaran;
use App\Services\TahunAjaranService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class PromoteAcademicYear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sikela:rollover-tahun-ajaran {--force : Jalankan aktivasi/promosi walau belum masuk tanggal trigger} {--target= : ID tahun ajaran target yang akan diaktifkan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Aktifkan tahun ajaran berikutnya secara otomatis (1 Januari / setelah periode berakhir) dan jalankan promosi kelas siswa secara idempoten.';

    public function handle(TahunAjaranService $service): int
    {
        if (! Schema::hasTable('tahun_ajaran')) {
            $this->warn('Tabel tahun_ajaran belum tersedia.');
            return self::SUCCESS;
        }

        $target = $this->resolveTarget();
        if (! $target) {
            $this->info('Tidak ada tahun ajaran target untuk diaktifkan.');
            return self::SUCCESS;
        }

        $active = TahunAjaran::active();
        $result = $service->activate($target, $active);
        $this->info($this->formatResult($target, $result, $active && $active->id === $target->id));

        return self::SUCCESS;
    }

    private function resolveTarget(): ?TahunAjaran
    {
        $targetId = $this->option('target');
        if ($targetId) {
            return TahunAjaran::find($targetId);
        }

        $active = TahunAjaran::active();
        $today = Carbon::today();

        if (! $active) {
            return TahunAjaran::orderByDesc('is_active')->orderBy('tahun')->first();
        }

        $next = TahunAjaran::where('id', '!=', $active->id)
            ->where('tahun', '>', $active->tahun)
            ->orderBy('tahun')
            ->first();

        // Aturan utama: otomatis aktif saat masuk 1 Januari tahun ajaran berikutnya.
        // Contoh: aktif 2026/2027 -> pada 2027-01-01 target 2027/2028.
        if ($next) {
            $nextStartYear = $this->startYearFromLabel($next->tahun);
            if ($nextStartYear !== null) {
                $triggerDate = Carbon::create($nextStartYear, 1, 1)->startOfDay();
                if ($this->option('force') || $today->greaterThanOrEqualTo($triggerDate)) {
                    return $next;
                }
            }
        }

        // Fallback: jika tanggal_selesai tahun aktif sudah lewat, aktifkan tahun berikutnya.
        if ($next && $active->tanggal_selesai) {
            $selesai = Carbon::parse($active->tanggal_selesai)->endOfDay();
            if ($this->option('force') || $today->greaterThan($selesai)) {
                return $next;
            }
        }

        if ($this->option('force')) {
            return $next;
        }

        return null;
    }

    private function startYearFromLabel(?string $tahun): ?int
    {
        if (! $tahun) {
            return null;
        }
        if (preg_match('/^(\d{4})\s*\/\s*(\d{4})$/', trim($tahun), $m)) {
            return (int) $m[1];
        }
        return null;
    }

    /**
     * @param array{promoted:bool,summary:array<string,int>} $result
     */
    private function formatResult(TahunAjaran $target, array $result, bool $alreadyActive = false): string
    {
        $summary = $result['summary'] ?? [];
        $status = $alreadyActive ? 'sudah aktif' : 'diaktifkan';

        if (! ($result['promoted'] ?? false)) {
            return "Tahun ajaran {$target->tahun} {$status}. Tidak ada promosi baru (sudah idempoten / tidak ada sumber).";
        }

        return "Tahun ajaran {$target->tahun} {$status}. Promosi: " . ((int) ($summary['promoted'] ?? 0)) . " naik kelas, " . ((int) ($summary['graduated'] ?? 0)) . " lulus/alumni, " . ((int) ($summary['classes_created'] ?? 0)) . " kelas dipetakan, " . ((int) ($summary['skipped'] ?? 0)) . " dilewati.";
    }
}
