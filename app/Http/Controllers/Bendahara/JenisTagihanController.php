<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\JenisTagihan;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\TingkatKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JenisTagihanController extends Controller
{
    public function index()
    {
        $tagihans = JenisTagihan::latest()->get();
        $kelasOptions = Kelas::with('jurusan')
            ->orderBy('tingkat_kelas')
            ->orderBy('nama_kelas')
            ->get();
        $jurusans = Jurusan::orderBy('kode_jurusan')->get();
        $tingkatOptions = TingkatKelas::orderByRaw("CASE nama_tingkat WHEN 'X' THEN 1 WHEN 'XI' THEN 2 WHEN 'XII' THEN 3 ELSE 99 END")
            ->get();

        $targetCombinations = $kelasOptions
            ->filter(fn ($kelas) => $kelas->jurusan_id)
            ->map(fn ($kelas) => [
                'tingkat' => $kelas->tingkat_kelas,
                'jurusan_id' => (int) $kelas->jurusan_id,
            ])
            ->unique(fn ($item) => $item['tingkat'] . '|' . $item['jurusan_id'])
            ->values();

        return view('pages.bendahara.tagihan.jenis', compact(
            'tagihans',
            'kelasOptions',
            'jurusans',
            'tingkatOptions',
            'targetCombinations',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tagihan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'batas_waktu' => 'required|date',
            'target_key' => 'required|string',
            'nominal' => 'required|numeric|min:0',
        ]);

        $kelasOptions = Kelas::with('jurusan')->get();
        $targetKey = (string) $request->target_key;

        if (!preg_match('/^tingkat:(.+)\|jurusan:(\d+(,\d+)*)$/', $targetKey, $matches)) {
            throw ValidationException::withMessages([
                'target_key' => 'Target tingkat kelas dan jurusan tidak valid.',
            ]);
        }

        $tingkat = strtoupper(trim($matches[1]));
        $jurusanIds = array_values(array_unique(array_map('intval', explode(',', $matches[2]))));
        $missingCombination = collect($jurusanIds)->contains(fn ($jurusanId) =>
            !Kelas::where('tingkat_kelas', $tingkat)->where('jurusan_id', $jurusanId)->exists()
        );

        if ($missingCombination) {
            throw ValidationException::withMessages([
                'target_key' => 'Kombinasi tingkat kelas dan jurusan tidak ditemukan.',
            ]);
        }

        $targetSasaran = $this->targetLabel($targetKey, $kelasOptions);

        DB::transaction(function () use ($request, $targetSasaran, $tingkat, $jurusanIds) {
            JenisTagihan::create([
                'nama_tagihan' => $request->nama_tagihan,
                'deskripsi' => $request->deskripsi,
                'nominal' => $request->nominal,
                'periode' => 'sekali_bayar',
                'tanggal_mulai' => $request->tanggal_mulai,
                'batas_waktu' => $request->batas_waktu,
                'target_sasaran' => $targetSasaran,
                'is_aktif' => true,
            ]);

            foreach ($jurusanIds as $jurusanId) {
                Kelas::where('tingkat_kelas', $tingkat)
                    ->where('jurusan_id', $jurusanId)
                    ->update(['nominal' => $request->nominal]);
            }
        });

        return redirect()->route('bendahara.tagihan.jenis')->with('success', 'Jenis tagihan berhasil ditambahkan dan nominal kelas diperbarui!');
    }

    public function toggleStatus($id)
    {
        $tagihan = JenisTagihan::findOrFail($id);
        $tagihan->update(['is_aktif' => !$tagihan->is_aktif]);

        return back()->with('success', 'Status tagihan berhasil diperbarui.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_tagihan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'batas_waktu' => 'required|date',
            'target_key' => 'required|string',
            'nominal' => 'required|numeric|min:0',
        ]);

        $targetKey = (string) $request->target_key;
        if (!preg_match('/^tingkat:(.+)\|jurusan:(\d+(,\d+)*)$/', $targetKey, $matches)) {
            throw ValidationException::withMessages([
                'target_key' => 'Target tingkat kelas dan jurusan tidak valid.',
            ]);
        }

        $tingkat = strtoupper(trim($matches[1]));
        $jurusanIds = array_values(array_unique(array_map('intval', explode(',', $matches[2]))));
        $missingCombination = collect($jurusanIds)->contains(fn ($jurusanId) =>
            !Kelas::where('tingkat_kelas', $tingkat)->where('jurusan_id', $jurusanId)->exists()
        );

        if ($missingCombination) {
            throw ValidationException::withMessages([
                'target_key' => 'Kombinasi tingkat kelas dan jurusan tidak ditemukan.',
            ]);
        }

        $kelasOptions = Kelas::with('jurusan')->get();
        $tagihan = JenisTagihan::findOrFail($id);

        DB::transaction(function () use ($request, $tagihan, $kelasOptions, $targetKey, $tingkat, $jurusanIds) {
            $tagihan->update([
                'nama_tagihan' => $request->nama_tagihan,
                'deskripsi' => $request->deskripsi,
                'nominal' => $request->nominal,
                'tanggal_mulai' => $request->tanggal_mulai,
                'batas_waktu' => $request->batas_waktu,
                'target_sasaran' => $this->targetLabel($targetKey, $kelasOptions),
            ]);

            foreach ($jurusanIds as $jurusanId) {
                Kelas::where('tingkat_kelas', $tingkat)
                    ->where('jurusan_id', $jurusanId)
                    ->update(['nominal' => $request->nominal]);
            }
        });

        return redirect()->route('bendahara.tagihan.jenis')->with('success', 'Jenis tagihan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        JenisTagihan::findOrFail($id)->delete();

        return redirect()->route('bendahara.tagihan.jenis')->with('success', 'Jenis tagihan berhasil dihapus!');
    }

    private function targetLabel(string $targetKey, $kelasOptions): string
    {
        if (preg_match('/^tingkat:(.+)\|jurusan:(\d+(,\d+)*)$/', $targetKey, $matches)) {
            $tingkat = $matches[1];
            $jurusanIds = array_map('intval', explode(',', $matches[2]));
            $jurusanLabels = collect($jurusanIds)->map(function ($jurusanId) use ($kelasOptions) {
                $jurusan = $kelasOptions->firstWhere('jurusan_id', $jurusanId)?->jurusan;

                return $jurusan ? ($jurusan->kode_jurusan ?: $jurusan->nama_jurusan) : 'Jurusan';
            })->all();

            return 'Tingkat ' . $tingkat . ' - Jurusan ' . implode(', Jurusan ', $jurusanLabels);
        }

        return 'Target tidak diketahui';
    }
}