<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TahunAjaranService
{
    public function active(): ?TahunAjaran
    {
        return TahunAjaran::active();
    }

    public function activeId(): ?int
    {
        return TahunAjaran::activeId();
    }

    /**
     * Aktifkan tahun ajaran. Jika tahun ajaran target belum memiliki data penempatan
     * (riwayat kelas) dan ada tahun sumber yang memiliki data, lakukan promosi otomatis
     * dari tahun sumber ke tahun target. Idempoten.
     */
    public function activate(TahunAjaran $target, ?TahunAjaran $source = null): array
    {
        return DB::transaction(function () use ($target, $source) {
            $previousActive = TahunAjaran::where('is_active', true)->first();

            TahunAjaran::where('id', '!=', $target->id)->update(['is_active' => false]);
            if (! $target->is_active) {
                $target->is_active = true;
                $target->save();
            }

            $promoted = false;
            $summary = [
                'promoted' => 0,
                'graduated' => 0,
                'skipped' => 0,
                'classes_created' => 0,
            ];

            $source = $this->resolvePromotionSource($target, $source ?? $previousActive);

            if ($source && $source->id !== $target->id && ! $this->yearHasPlacements($target->id)) {
                if ($this->yearHasPlacements($source->id) || $this->sourceHasCurrentStudents($source->id)) {
                    $summary = $this->promoteFromYear($source, $target);
                    $promoted = true;
                }
            }

            // Sinkronkan pointer siswa untuk tampilan aktif jika target sudah punya riwayat.
            $this->syncCurrentStudentPlacement($target);

            return [
                'target' => $target->fresh(),
                'source' => $source?->fresh(),
                'promoted' => $promoted,
                'summary' => $summary,
            ];
        });
    }

    public function resolvePromotionSource(TahunAjaran $target, ?TahunAjaran $preferred = null): ?TahunAjaran
    {
        if ($preferred && $preferred->id !== $target->id) {
            return $preferred;
        }

        // Cari tahun ajaran sebelumnya yang punya data penempatan / siswa.
        return TahunAjaran::query()
            ->where('id', '!=', $target->id)
            ->orderByDesc('is_active')
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->get()
            ->first(function (TahunAjaran $candidate) use ($target) {
                // Hindari memilih tahun "lebih baru" secara id ketika target baru dibuat tanpa tanggal.
                if ($this->yearHasPlacements($candidate->id) || $this->sourceHasCurrentStudents($candidate->id)) {
                    // Prefer kandidat yang bukan target dan tampak sebagai tahun sumber.
                    return $candidate->id !== $target->id;
                }
                return false;
            });
    }

    public function yearHasPlacements(int $tahunAjaranId): bool
    {
        if (! Schema::hasTable('riwayat_kelas')) {
            return false;
        }

        return RiwayatKelas::where('tahun_ajaran_id', $tahunAjaranId)->exists();
    }

    public function sourceHasCurrentStudents(int $tahunAjaranId): bool
    {
        return Siswa::where('tahun_ajaran_id', $tahunAjaranId)->exists();
    }

    /**
     * Promosi idempoten dari tahun sumber ke tahun target.
     */
    public function promoteFromYear(TahunAjaran $source, TahunAjaran $target): array
    {
        $summary = ['promoted' => 0, 'graduated' => 0, 'skipped' => 0, 'classes_created' => 0];

        if ($this->yearHasPlacements($target->id)) {
            return $summary; // sudah pernah dipromosikan
        }

        $this->ensureClassesForTargetYear($source, $target, $summary);

        $sourceRows = $this->sourcePlacementRows($source);

        foreach ($sourceRows as $row) {
            /** @var Siswa $siswa */
            $siswa = $row['siswa'];
            $kelas = $row['kelas'];
            $tingkat = $row['tingkat'];
            $status = $row['status'];

            // Idempotensi per siswa+tahun target.
            if (RiwayatKelas::where('siswa_id', $siswa->id)->where('tahun_ajaran_id', $target->id)->exists()) {
                $summary['skipped']++;
                continue;
            }

            // Hanya siswa aktif yang dipromosikan.
            if (strtolower((string) $status) !== 'aktif') {
                $this->recordHistory($siswa, $kelas?->id, $kelas?->id, $tingkat?->id, $source->id, $this->mapNonActiveJenis($status), $status, 'Riwayat status pada tahun ajaran ' . $source->tahun . '.');
                $summary['skipped']++;
                continue;
            }

            $level = $this->normalizeLevel($tingkat?->nama_tingkat ?: ($kelas?->tingkat_kelas));
            $nextLevel = $this->nextLevel($level);

            if ($nextLevel === null) {
                // XII atau tingkat tidak dikenal -> lulus/alumni
                $this->recordHistory($siswa, $kelas?->id, null, $tingkat?->id, $target->id, 'kelulusan', 'Lulus', 'Lulus/Alumni dari ' . ($kelas?->nama_kelas ?? '-') . ' pada tahun ajaran ' . $source->tahun . '.');

                // Update pointer siswa ke status lulus (tanpa kelas aktif tahun baru)
                $siswa->forceFill([
                    'kelas_id' => $kelas?->id, // tetap referensi terakhir (arsip), tidak masuk kelas aktif target
                    'tingkat_id' => $tingkat?->id,
                    'tahun_ajaran_id' => $target->id,
                    'status' => 'Lulus',
                ])->save();

                $summary['graduated']++;
                continue;
            }

            $targetKelas = $this->findOrCreateMappedClass($kelas, $source, $target, $nextLevel, $summary);
            $targetTingkat = $this->resolveTingkatForClass($targetKelas);

            $this->recordHistory($siswa, $kelas?->id, $targetKelas?->id, $targetTingkat?->id ?? $tingkat?->id, $target->id, 'kenaikan', 'Aktif', 'Kenaikan otomatis dari ' . ($kelas?->nama_kelas ?? '-') . ' (' . ($level ?: '-') . ') ke ' . ($targetKelas?->nama_kelas ?? '-') . ' (' . $nextLevel . ').');

            $siswa->forceFill([
                'kelas_id' => $targetKelas?->id ?? $siswa->kelas_id,
                'tingkat_id' => $targetTingkat?->id ?? $siswa->tingkat_id,
                'tahun_ajaran_id' => $target->id,
                'status' => 'Aktif',
            ])->save();

            $summary['promoted']++;
        }

        return $summary;
    }

    /**
     * Pastikan baris riwayat tahun sumber ada (untuk data lama yang belum punya riwayat).
     */
    public function backfillSourcePlacements(TahunAjaran $source): void
    {
        if (! Schema::hasTable('riwayat_kelas')) {
            return;
        }

        $siswas = Siswa::with(['kelas', 'tingkat'])
            ->where('tahun_ajaran_id', $source->id)
            ->get();

        foreach ($siswas as $siswa) {
            if (RiwayatKelas::where('siswa_id', $siswa->id)->where('tahun_ajaran_id', $source->id)->exists()) {
                continue;
            }

            $this->recordHistory(
                $siswa,
                $siswa->kelas_id,
                $siswa->kelas_id,
                $siswa->tingkat_id,
                $source->id,
                'pindah_kelas',
                $siswa->status ?: 'Aktif',
                'Penempatan awal pada tahun ajaran ' . $source->tahun . '.'
            );
        }
    }

    /**
     * @return array<int, array{siswa:Siswa, kelas:?Kelas, tingkat:?TingkatKelas, status:string}>
     */
    private function sourcePlacementRows(TahunAjaran $source): array
    {
        $this->backfillSourcePlacements($source);

        $rows = [];

        $riwayats = RiwayatKelas::with(['siswa', 'kelasTujuan', 'kelasAsal', 'tingkat'])
            ->where('tahun_ajaran_id', $source->id)
            ->get();

        if ($riwayats->isNotEmpty()) {
            foreach ($riwayats as $riwayat) {
                if (! $riwayat->siswa) {
                    continue;
                }
                $kelas = $riwayat->kelasTujuan ?: $riwayat->kelasAsal ?: $riwayat->siswa->kelas;
                $tingkat = $riwayat->tingkat ?: $riwayat->siswa->tingkat;
                $status = $riwayat->status_akhir ?: $riwayat->siswa->status;
                $rows[] = [
                    'siswa' => $riwayat->siswa,
                    'kelas' => $kelas,
                    'tingkat' => $tingkat,
                    'status' => (string) $status,
                ];
            }
            return $rows;
        }

        // Fallback data lama tanpa riwayat.
        $siswas = Siswa::with(['kelas', 'tingkat'])
            ->where('tahun_ajaran_id', $source->id)
            ->orWhereNull('tahun_ajaran_id')
            ->get();

        foreach ($siswas as $siswa) {
            $rows[] = [
                'siswa' => $siswa,
                'kelas' => $siswa->kelas,
                'tingkat' => $siswa->tingkat,
                'status' => (string) ($siswa->status ?: 'Aktif'),
            ];
        }

        return $rows;
    }

    private function ensureClassesForTargetYear(TahunAjaran $source, TahunAjaran $target, array &$summary): void
    {
        $sourceClasses = Kelas::where('tahun_ajaran_id', $source->id)->get();
        if ($sourceClasses->isEmpty()) {
            $sourceClasses = Kelas::where('tahun_ajaran', $source->tahun)->get();
        }

        foreach ($sourceClasses as $kelas) {
            $level = $this->normalizeLevel($kelas->tingkat_kelas);
            $nextLevel = $this->nextLevel($level);
            if ($nextLevel === null) {
                continue; // kelas XII tidak dipetakan ke tahun baru
            }

            $existing = Kelas::where('tahun_ajaran_id', $target->id)
                ->where('tingkat_kelas', $nextLevel)
                ->where('nama_kelas', $kelas->nama_kelas)
                ->first();

            if (! $existing) {
                Kelas::create([
                    'nama_kelas' => $kelas->nama_kelas,
                    'tingkat_kelas' => $nextLevel,
                    'tahun_ajaran_id' => $target->id,
                    'tahun_ajaran' => $target->tahun,
                    'status' => $kelas->status ?: 'Aktif',
                ]);
                $summary['classes_created']++;
            }
        }
    }

    private function findOrCreateMappedClass(?Kelas $sourceClass, TahunAjaran $source, TahunAjaran $target, string $nextLevel, array &$summary): ?Kelas
    {
        if (! $sourceClass) {
            return null;
        }

        $kelas = Kelas::where('tahun_ajaran_id', $target->id)
            ->where('tingkat_kelas', $nextLevel)
            ->where('nama_kelas', $sourceClass->nama_kelas)
            ->first();

        if ($kelas) {
            return $kelas;
        }

        $kelas = Kelas::create([
            'nama_kelas' => $sourceClass->nama_kelas,
            'tingkat_kelas' => $nextLevel,
            'tahun_ajaran_id' => $target->id,
            'tahun_ajaran' => $target->tahun,
            'status' => $sourceClass->status ?: 'Aktif',
        ]);
        $summary['classes_created']++;

        return $kelas;
    }

    private function resolveTingkatForClass(?Kelas $kelas): ?TingkatKelas
    {
        if (! $kelas) {
            return null;
        }

        return TingkatKelas::where('nama_tingkat', $kelas->tingkat_kelas)->first();
    }

    private function recordHistory(Siswa $siswa, ?int $kelasAsalId, ?int $kelasTujuanId, ?int $tingkatId, ?int $tahunAjaranId, string $jenis, ?string $statusAkhir, ?string $keterangan = null): void
    {
        if (! Schema::hasTable('riwayat_kelas') || ! $tahunAjaranId) {
            return;
        }

        $payload = [
            'kelas_asal_id' => $kelasAsalId,
            'kelas_tujuan_id' => $kelasTujuanId,
            'tingkat_id' => $tingkatId,
            'jenis' => $jenis,
            'status_akhir' => $statusAkhir,
            'keterangan' => $keterangan,
            'tanggal_proses' => Carbon::now()->toDateString(),
        ];

        $existing = RiwayatKelas::where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->first();

        if ($existing) {
            $existing->fill($payload)->save();
            return;
        }

        RiwayatKelas::create($payload + [
            'siswa_id' => $siswa->id,
            'tahun_ajaran_id' => $tahunAjaranId,
        ]);
    }

    private function normalizeLevel(?string $level): ?string
    {
        $level = strtoupper(trim((string) $level));
        return in_array($level, ['X', 'XI', 'XII'], true) ? $level : null;
    }

    private function nextLevel(?string $level): ?string
    {
        return match ($level) {
            'X' => 'XI',
            'XI' => 'XII',
            default => null, // XII atau tidak dikenal
        };
    }

    private function mapNonActiveJenis(string $status): string
    {
        return match (strtolower(trim($status))) {
            'lulus' => 'kelulusan',
            'pindah' => 'mutasi_keluar',
            default => 'pindah_kelas',
        };
    }

    /**
     * Saat melihat tahun aktif tertentu, sinkronkan pointer siswa agar modul lain
     * yang masih membaca siswa.kelas_id/tahun_ajaran_id tetap konsisten.
     * Tidak menghapus riwayat; hanya menyelaraskan pointer ke tahun aktif.
     */
    public function syncCurrentStudentPlacement(TahunAjaran $activeYear): void
    {
        if (! Schema::hasTable('riwayat_kelas')) {
            // Fallback: minimal pastikan siswa yang punya riwayat di tabel siswa pada tahun ini tetap konsisten.
            return;
        }

        $riwayats = RiwayatKelas::where('tahun_ajaran_id', $activeYear->id)->get();
        foreach ($riwayats as $riwayat) {
            $siswa = Siswa::find($riwayat->siswa_id);
            if (! $siswa) {
                continue;
            }

            $updates = [
                'tahun_ajaran_id' => $activeYear->id,
            ];

            if ($riwayat->kelas_tujuan_id) {
                $updates['kelas_id'] = $riwayat->kelas_tujuan_id;
            }
            if ($riwayat->tingkat_id) {
                $updates['tingkat_id'] = $riwayat->tingkat_id;
            }
            if ($riwayat->status_akhir) {
                $updates['status'] = $riwayat->status_akhir;
            }

            // Untuk kasus lulus: tetap simpan tahun ajaran target (tahun kelulusan diproses) tanpa kelas aktif baru.
            $siswa->forceFill($updates)->save();
        }
    }
}
