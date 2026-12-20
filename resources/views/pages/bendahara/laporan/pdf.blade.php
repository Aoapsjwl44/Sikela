<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Umum</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 15mm 18mm 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
            color: #0f172a;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        /* Kop / Judul Laporan */
        .kop-surat {
            text-align: center;
            border-bottom: 2px solid #065f46;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop-surat .instansi {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #065f46;
            margin-bottom: 2px;
        }

        .kop-surat .judul {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0;
            color: #0f172a;
        }

        .kop-surat .subjudul {
            font-size: 10px;
            color: #475569;
            margin: 0;
        }

        /* Info Periode & Filter */
        .info-bar {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10px;
        }

        .info-bar td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .info-bar .right {
            text-align: right;
            color: #475569;
        }

        /* Ringkasan Saldo */
        .summary-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }

        .summary-box {
            border: 1px solid #cbd5e1;
            border-top: 3px solid #065f46;
            padding: 8px 10px;
            background-color: #f8fafc;
            width: 33.33%;
        }

        .summary-box.pengeluaran {
            border-top-color: #be123c;
        }

        .summary-box.saldo {
            border-top-color: #0f766e;
            background-color: #f0fdfa;
        }

        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #475569;
            margin-bottom: 3px;
        }

        .summary-value {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }

        .text-masuk {
            color: #047857;
        }

        .text-keluar {
            color: #be123c;
        }

        .text-saldo {
            color: #0f766e;
        }

        /* Tabel Data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 9.8px;
        }

        table.data-table thead th {
            background-color: #ecfdf5;
            color: #064e3b;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #94a3b8;
        }

        table.data-table tbody td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        table.data-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        table.data-table tfoot td {
            padding: 7px 8px;
            border: 1px solid #94a3b8;
            background-color: #f1f5f9;
            font-weight: bold;
        }

        table.data-table tfoot tr.saldo-row td {
            background-color: #ccfbf1;
            color: #134e4a;
            font-size: 10.5px;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .nowrap {
            white-space: nowrap;
        }

        .empty-row {
            text-align: center;
            padding: 18px !important;
            color: #64748b;
            font-style: italic;
        }

        /* Tanda Tangan */
        .ttd-wrapper {
            width: 100%;
            margin-top: 24px;
            page-break-inside: avoid;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ttd-table td {
            width: 50%;
            vertical-align: top;
            padding: 4px 10px;
            font-size: 10px;
        }

        .ttd-box {
            text-align: center;
        }

        .ttd-space {
            height: 58px;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        /* Tombol Print saat dibuka langsung di browser */
        .print-toolbar {
            text-align: right;
            margin-bottom: 12px;
        }

        .btn-print {
            background: #065f46;
            color: #ffffff;
            border: none;
            padding: 7px 14px;
            font-size: 11px;
            border-radius: 4px;
            cursor: pointer;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    @php
        $namaBulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $labelBulan = !empty($bulan) && isset($namaBulanList[(int) $bulan])
            ? $namaBulanList[(int) $bulan]
            : 'Semua Bulan';
        $labelTahun = !empty($tahun) ? $tahun : 'Semua Tahun';
        $labelTipe = match($tipe ?? '') {
            'pemasukan' => 'Pemasukan SPP & Non-SPP',
            'pengeluaran' => 'Pengeluaran',
            default => 'Semua Tipe',
        };
    @endphp

    @if (!empty($isPrintPreview))
        <div class="print-toolbar no-print">
            <button type="button" class="btn-print" onclick="window.print()">Cetak Halaman</button>
        </div>
    @endif

    <div class="kop-surat">
        <div class="instansi">SIKELA &bull; Sistem Keuangan &amp; Layanan</div>
        <h1 class="judul">Laporan Kas Umum</h1>
        <p class="subjudul">Rekapitulasi Pemasukan, Pengeluaran, dan Saldo Kas Umum</p>
    </div>

    <table class="info-bar">
        <tr>
            <td>
                <strong>Periode:</strong> {{ $labelBulan }} {{ $labelTahun }}<br>
                <strong>Tipe Transaksi:</strong> {{ $labelTipe }}
                @if (!empty($search))
                    <br><strong>Pencarian:</strong> "{{ $search }}"
                @endif
            </td>
            <td class="right">
                <strong>Dicetak pada:</strong><br>
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
            </td>
        </tr>
    </table>

    <table class="summary-grid">
        <tr>
            <td class="summary-box">
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value text-masuk">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </td>
            <td class="summary-box pengeluaran">
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value text-keluar">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </td>
            <td class="summary-box saldo">
                <div class="summary-label">Saldo Akhir</div>
                <div class="summary-value text-saldo">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 34px;">No</th>
                <th class="nowrap" style="width: 76px;">Tanggal</th>
                <th class="nowrap" style="width: 112px;">Kode</th>
                <th style="width: 95px;">Tipe</th>
                <th>Keterangan</th>
                <th class="text-right nowrap" style="width: 96px;">Pemasukan</th>
                <th class="text-right nowrap" style="width: 96px;">Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporans as $index => $item)
                @php
                    $isPemasukan = $item->tipe_transaksi !== 'pengeluaran';
                    $isSpp = $item->sumber === 'spp';
                    $kodeTransaksi = $isSpp
                        ? 'SPP-' . str_pad((string) $item->sumber_id, 5, '0', STR_PAD_LEFT)
                        : ($item->kode_transaksi ?? '-');
                    $keterangan = $isSpp
                        ? 'SPP' . (!empty($item->bulan_spp) ? ' ' . ucfirst((string) $item->bulan_spp) : '') . ' - ' . ($item->nama_siswa ?: 'Siswa') . (!empty($item->nis_siswa) ? ' (NIS: ' . $item->nis_siswa . ')' : '') . (!empty($item->keterangan) ? ' - ' . $item->keterangan : '')
                        : ($item->keterangan ?? '-');
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="nowrap">{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}</td>
                    <td class="nowrap">{{ $kodeTransaksi ?? '-' }}</td>
                    <td>{{ $isPemasukan ? ($isSpp ? 'Pemasukan SPP' : 'Pemasukan Non-SPP') : 'Pengeluaran' }}</td>
                    <td>{{ $keterangan ?: '-' }}</td>
                    <td class="text-right nowrap text-masuk">
                        {{ $isPemasukan ? 'Rp ' . number_format($item->nominal, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right nowrap text-keluar">
                        {{ !$isPemasukan ? 'Rp ' . number_format($item->nominal, 0, ',', '.') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        Tidak ada data transaksi pada periode yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if ($laporans->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right">Total</td>
                    <td class="text-right nowrap text-masuk">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                    <td class="text-right nowrap text-keluar">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                </tr>
                <tr class="saldo-row">
                    <td colspan="5" class="text-right">Saldo Akhir</td>
                    <td colspan="2" class="text-right nowrap">Rp {{ number_format($saldo, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="ttd-wrapper">
        <table class="ttd-table">
            <tr>
                <td></td>
                <td class="ttd-box">
                    <div>Mengetahui,</div>
                    <div>Bendahara Utama</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-nama">Siti Aminah, S.E.</div>
                    <div>NIP. -</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>