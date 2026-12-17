<?php

namespace App\Http\Controllers\PetugasKeuangan;

use App\Http\Controllers\Controller;
use App\Models\TransaksiSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function index()
    {
        return view('pages.petugas-keuangan.pembayaran.index');
    }

    public function create()
    {
       $user = auth()->user();

        if (!$user) {
        return redirect()->route('login')
        ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!$user->tingkat_id) {
        abort(403, 'Akun Petugas Keuangan belum memiliki tingkat yang ditugaskan.');
        }

$tingkatId = $user->tingkat_id;

        if ($tingkat) {
            $siswas = DB::table('siswa')
                ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
                ->where('siswa.tingkat_id', $tingkat->id)
                ->where('siswa.status', 'Aktif')
                ->orderBy('siswa.nama_lengkap')
                ->get([
                    'siswa.id',
                    'siswa.nama_lengkap',
                    'siswa.NIS',
                    'kelas.nama_kelas',
                ]);
        }

        $tahunAjaranAktif = DB::table('tahun_ajaran')
            ->where('is_active', true)
            ->first();

        return view('pages.petugas-keuangan.pembayaran.create', [
            'siswas' => $siswas,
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

        if (! $tingkat) {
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
            'tahun_ajaran_id' => [
                'required',
                'integer',
                Rule::exists('tahun_ajaran', 'id')->where('is_active', true),
            ],
            'bulan' => [
                'required',
                Rule::in([
                    'Januari', 'Februari', 'Maret', 'April',
                    'Mei', 'Juni', 'Juli', 'Agustus',
                    'September', 'Oktober', 'November', 'Desember',
                ]),
            ],
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
            'metode_pembayaran' => ['required', Rule::in(['tunai', 'transfer'])],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $bulan = strtolower($data['bulan']);
        $transaksiSudahAda = DB::table('transaksi_spp')
            ->where('siswa_id', $data['siswa_id'])
            ->where('tahun_ajaran_id', $data['tahun_ajaran_id'])
            ->where('bulan_saat_bayar', $bulan)
            ->exists();

        if ($transaksiSudahAda) {
            throw ValidationException::withMessages([
                'bulan' => 'Pembayaran untuk siswa ini pada bulan dan tahun ajaran tersebut sudah tercatat.',
            ]);
        }

        TransaksiSpp::create([
            'siswa_id' => $data['siswa_id'],
            'petugas_id' => auth()->id(),
            'tahun_ajaran_id' => $data['tahun_ajaran_id'],
            'tingkat_saat_bayar' => $tingkat->nama_tingkat,
            'bulan_saat_bayar' => $bulan,
            'nominal_bayar' => $data['jumlah'],
            'metode_pembayaran' => $data['metode_pembayaran'],
            'catatan' => $data['keterangan'] ?? null,
            'tanggal_bayar' => $data['tanggal'],
        ]);
        // Setelah transaksi berhasil dibuat
        $transaksi = TransaksiSpp::latest()->first();
        $transaksi->nomor_kuitansi = 'KWT/'
        . date('Y') . '/'
        . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT);

        $transaksi->save();

        
        return redirect()
        ->route(
            'petugas-keuangan.kuitansi.show', $transaksi->id)
            ->with('success', 'Pembayaran berhasil disimpan dan kuitansi dibuat.');

    }
}

