<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\TransaksiSpp;
use App\Models\TunggakanSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $tingkat = $user->tingkat_id
            ? DB::table('tingkat_kelas')->where('id', $user->tingkat_id)->value('nama_tingkat')
            : null;

        $query = DB::table('transaksi_spp')
            ->join('siswa', 'siswa.id', '=', 'transaksi_spp.siswa_id')
            ->leftJoin('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->leftJoin('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
            ->whereNull('siswa.deleted_at');

        if ($user->tingkat_id) {
            $query->where('siswa.tingkat_id', $user->tingkat_id);
        }

        if ($request->filled('cari')) {
            $search = trim($request->string('cari')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('siswa.nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('siswa.NIS', 'like', "%{$search}%")
                    ->orWhere('transaksi_spp.kode_transaksi', 'like', "%{$search}%")
                    ->orWhere('transaksi_spp.nomor_kuitansi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('bulan') && ctype_digit((string) $request->input('bulan'))) {
            $query->whereMonth('transaksi_spp.tanggal_bayar', (int) $request->input('bulan'));
        }

        if ($request->filled('jurusan')) {
            $query->where('jurusans.id', $request->input('jurusan'));
        }

        $statusFilter = [
            'Berhasil' => ['lunas'],
            'Menunggu' => ['menunggu', 'menunggu_verifikasi'],
            'Ditolak' => ['ditolak', 'gagal'],
        ];
        if (isset($statusFilter[$request->input('status')])) {
            $query->whereIn('transaksi_spp.status', $statusFilter[$request->input('status')]);
        }

        $summary = (clone $query)->selectRaw(
            "COUNT(*) as total_transaksi,
            SUM(CASE WHEN LOWER(transaksi_spp.status) = 'lunas' THEN transaksi_spp.nominal_bayar ELSE 0 END) as total_pemasukan,
            SUM(CASE WHEN DATE(transaksi_spp.tanggal_bayar) = ? THEN 1 ELSE 0 END) as transaksi_hari_ini",
            [today()->toDateString()]
        )->first();

        $transaksi = $query
            ->select([
                'transaksi_spp.id',
                'transaksi_spp.kode_transaksi',
                'transaksi_spp.nomor_kuitansi',
                'transaksi_spp.tahun_ajaran_id',
                'transaksi_spp.nominal_bayar',
                'transaksi_spp.metode_pembayaran',
                'transaksi_spp.status',
                'transaksi_spp.tanggal_bayar',
                'siswa.nama_lengkap',
                'siswa.NIS',
                'kelas.nama_kelas',
                'jurusans.nama_jurusan',
                'tahun_ajaran.tahun as tahun_ajaran',
            ])
            ->leftJoin('tahun_ajaran', 'tahun_ajaran.id', '=', 'transaksi_spp.tahun_ajaran_id')
            ->orderByDesc('transaksi_spp.tanggal_bayar')
            ->orderByDesc('transaksi_spp.id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn ($item) => [
                'id' => $item->id,
                'kode' => $item->kode_transaksi ?: 'TRX-'.str_pad((string) $item->id, 6, '0', STR_PAD_LEFT),
                'nama' => $item->nama_lengkap,
                'nis' => $item->NIS,
                'kelas' => $item->nama_kelas ?? '—',
                'jurusan' => $item->nama_jurusan ?? '—',
                'bulan' => $item->tahun_ajaran ?? '—',
                'tanggal' => $item->tanggal_bayar ? Carbon::parse($item->tanggal_bayar)->translatedFormat('d M Y') : '—',
                'jumlah' => (float) $item->nominal_bayar,
                'metode' => ucfirst($item->metode_pembayaran ?? '—'),
                'status' => match (strtolower((string) $item->status)) {
                    'lunas' => 'Berhasil',
                    'ditolak', 'gagal' => 'Ditolak',
                    default => 'Menunggu',
                },
                'kuitansi_id' => $item->id,
            ]);

        $jurusanOptions = DB::table('jurusans')
            ->join('kelas', 'kelas.jurusan_id', '=', 'jurusans.id')
            ->join('siswa', 'siswa.kelas_id', '=', 'kelas.id')
            ->whereNull('siswa.deleted_at')
            ->when($user->tingkat_id, fn ($builder) => $builder->where('siswa.tingkat_id', $user->tingkat_id))
            ->select('jurusans.id', 'jurusans.nama_jurusan')
            ->distinct()
            ->orderBy('jurusans.nama_jurusan')
            ->get();

        $pembayaranMenunggu = TransaksiSpp::with(['siswa.kelas.jurusan', 'tahunAjaran'])
            ->whereIn('status', ['menunggu', 'menunggu_verifikasi'])
            ->whereHas('siswa', function ($query) use ($user) {
                $query->whereNull('deleted_at');
                $query->where('tingkat_id', $user->tingkat_id);
            })
            ->when(! $user->tingkat_id, fn ($query) => $query->whereRaw('1 = 0'))
            ->latest('tanggal_bayar')
            ->latest('id')
            ->get();

        return view('pages.petugas-keuangan.pembayaran.index', [
            'tingkat' => $tingkat ?? 'Belum ditentukan',
            'transaksi' => $transaksi,
            'totalTransaksi' => (int) ($summary->total_transaksi ?? 0),
            'totalPemasukan' => (float) ($summary->total_pemasukan ?? 0),
            'transaksiHariIni' => (int) ($summary->transaksi_hari_ini ?? 0),
            'jurusanOptions' => $jurusanOptions,
            'pembayaranMenunggu' => $pembayaranMenunggu,
        ]);
    }

    public function create()
    {
        $user = auth()->user();

        if ($user === null) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (empty($user->tingkat_id)) {
            abort(403, 'Akun Petugas Keuangan belum memiliki tingkat yang ditugaskan.');
        }

        $tingkatId = $user->tingkat_id;
        $tingkat = DB::table('tingkat_kelas')->where('id', $tingkatId)->first();
        $siswas = collect();
        $jurusanOptions = collect();

        if ($tingkat) {
            $jurusanOptions = DB::table('jurusans')
                ->join('kelas', 'kelas.jurusan_id', '=', 'jurusans.id')
                ->join('siswa', 'siswa.kelas_id', '=', 'kelas.id')
                ->where('siswa.tingkat_id', $tingkat->id)
                ->where('siswa.status', 'Aktif')
                ->whereNull('siswa.deleted_at')
                ->select('jurusans.id', 'jurusans.nama_jurusan')
                ->distinct()
                ->orderBy('jurusans.nama_jurusan')
                ->get();

            $siswas = DB::table('siswa')
                ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
                ->leftJoin('jurusans', 'jurusans.id', '=', 'kelas.jurusan_id')
                ->where('siswa.tingkat_id', $tingkat->id)
                ->where('siswa.status', 'Aktif')
                ->whereNull('siswa.deleted_at')
                ->orderBy('siswa.nama_lengkap')
                ->get([
                    'siswa.id',
                    'siswa.nama_lengkap',
                    'siswa.NIS',
                    'kelas.nama_kelas',
                    'jurusans.id as jurusan_id',
                    'jurusans.nama_jurusan',
                ]);
        }

        $tahunAjaranAktif = DB::table('tahun_ajaran')
            ->where('is_active', true)
            ->first();

        return view('pages.petugas-keuangan.pembayaran.create', [
            'siswas' => $siswas,
            'jurusanOptions' => $jurusanOptions,
            'tingkat' => $tingkat->nama_tingkat ?? 'Belum ditentukan',
            'tahunAjaranAktif' => $tahunAjaranAktif,
        ]);
    }

    public function store(Request $request)
    {
        $tingkatId = auth()->user()->tingkat_id;
        $tingkat = $tingkatId
            ? DB::table('tingkat_kelas')->where('id', $tingkatId)->first()
            : null;

        if ($tingkat === null) {
            throw ValidationException::withMessages([
                'tingkat_id' => 'Tingkat kelas belum ditetapkan untuk akun petugas ini.',
            ]);
        }

        $data = $request->validate([
            'siswa_id' => [
                'required',
                'integer',
                Rule::exists('siswa', 'id')
                    ->where('tingkat_id', $tingkat->id)
                    ->where('status', 'Aktif'),
            ],
            'jurusan_id' => ['required', 'integer', Rule::exists('jurusans', 'id')],
            'tahun_ajaran_id' => [
                'required',
                'integer',
                Rule::exists('tahun_ajaran', 'id')->where('is_active', true),
            ],
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
            'metode_pembayaran' => ['required', Rule::in(['tunai', 'transfer'])],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $siswaSesuaiJurusan = DB::table('siswa')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->where('siswa.id', $data['siswa_id'])
            ->where('siswa.tingkat_id', $tingkat->id)
            ->where('siswa.status', 'Aktif')
            ->whereNull('siswa.deleted_at')
            ->where('kelas.jurusan_id', $data['jurusan_id'])
            ->exists();

        if (! $siswaSesuaiJurusan) {
            throw ValidationException::withMessages([
                'siswa_id' => 'Siswa harus berasal dari jurusan yang dipilih dan tingkat yang ditugaskan.',
            ]);
        }

        $transaksiSudahAda = DB::table('transaksi_spp')
            ->where('siswa_id', $data['siswa_id'])
            ->where('tahun_ajaran_id', $data['tahun_ajaran_id'])
            ->exists();

        if ($transaksiSudahAda) {
            throw ValidationException::withMessages([
                'siswa_id' => 'Pembayaran SPP untuk siswa ini pada tahun ajaran tersebut sudah tercatat.',
            ]);
        }

        $transaksi = TransaksiSpp::create([
            'siswa_id' => $data['siswa_id'],
            'petugas_id' => auth()->id(),
            'tahun_ajaran_id' => $data['tahun_ajaran_id'],
            'tingkat_saat_bayar' => $tingkat->nama_tingkat,
            'nominal_bayar' => $data['jumlah'],
            'metode_pembayaran' => $data['metode_pembayaran'],
            'catatan' => $data['keterangan'] ?? null,
            'tanggal_bayar' => $data['tanggal'],
            'status' => 'lunas',
        ]);

        $transaksi->nomor_kuitansi = 'KWT/'.date('Y').'/'.str_pad((string) $transaksi->id, 5, '0', STR_PAD_LEFT);
        $transaksi->save();

        $this->syncSppTunggakan(
            (int) $data['siswa_id'],
            (int) $data['tahun_ajaran_id'],
        );

        return redirect()
            ->route('petugas-keuangan.kuitansi.show', $transaksi->id)
            ->with('success', 'Pembayaran SPP tahunan berhasil disimpan dan kuitansi dibuat.');
    }

    public function verifikasi(Request $request, int $id)
    {
        $transaksi = $this->findPembayaranMenungguUntukPetugas($id);

        $data = $request->validate([
            'catatan_verifikasi' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! $transaksi->nomor_kuitansi) {
            $transaksi->nomor_kuitansi = TransaksiSpp::generateNomorKuitansi($transaksi);
        }

        $transaksi->update([
            'status' => 'lunas',
            'petugas_id' => auth()->id(),
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        $transaksi->save();

        $this->syncSppTunggakan(
            (int) $transaksi->siswa_id,
            (int) $transaksi->tahun_ajaran_id,
        );

        return back()->with('success', 'Pembayaran berhasil diverifikasi dan kuitansi diterbitkan.');
    }

    public function tolak(Request $request, int $id)
    {
        $transaksi = $this->findPembayaranMenungguUntukPetugas($id);

        $data = $request->validate([
            'catatan_verifikasi' => ['required', 'string', 'max:1000'],
        ]);

        $transaksi->update([
            'status' => 'ditolak',
            'petugas_id' => auth()->id(),
            'catatan_verifikasi' => $data['catatan_verifikasi'],
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pembayaran ditolak dan alasan penolakan telah dicatat.');
    }

    private function findPembayaranMenungguUntukPetugas(int $id): TransaksiSpp
    {
        $user = auth()->user();

        if (! $user->tingkat_id) {
            abort(403, 'Akun petugas belum memiliki tingkat yang ditugaskan.');
        }

        return TransaksiSpp::query()
            ->whereKey($id)
            ->whereIn('status', ['menunggu', 'menunggu_verifikasi'])
            ->whereHas('siswa', function ($query) use ($user) {
                $query->whereNull('deleted_at');
                $query->where('tingkat_id', $user->tingkat_id);
            })
            ->firstOrFail();
    }

    private function syncSppTunggakan(int $siswaId, int $tahunAjaranId): void
    {
        $siswa = Siswa::find($siswaId);
        if (! $siswa || ! $siswa->NISN) {
            return;
        }

        $totalDibayar = (float) TransaksiSpp::where('siswa_id', $siswaId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('status', 'lunas')
            ->sum('nominal_bayar');

        TunggakanSiswa::where('nisn_siswa', $siswa->NISN)
            ->whereHas('jenisTagihan', function ($query) {
                $query->whereRaw('LOWER(nama_tagihan) LIKE ?', ['%spp%']);
            })
            ->get()
            ->each(function (TunggakanSiswa $tunggakan) use ($totalDibayar) {
                $totalTagihan = (float) $tunggakan->total_tagihan;
                $sudahDibayar = min($totalTagihan, $totalDibayar);
                $sisa = max(0, $totalTagihan - $sudahDibayar);

                $tunggakan->update([
                    'sudah_dibayar' => $sudahDibayar,
                    'sisa_tunggakan' => $sisa,
                    'status_lunas' => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
                ]);
            });
    }
}
