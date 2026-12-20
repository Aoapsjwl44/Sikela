<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Pembayaran SPP</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            margin: 24px;
        }
        .receipt-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 24px;
        }
        .header {
            border-bottom: 2px solid #047857;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: #065f46;
            text-transform: uppercase;
        }
        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #334155;
            margin-top: 4px;
        }
        .meta {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .info-table td {
            padding: 6px 4px;
            vertical-align: top;
        }
        .label {
            width: 28%;
            font-weight: bold;
            color: #334155;
        }
        .sep {
            width: 3%;
        }
        .amount-box {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 22px;
        }
        .amount-label {
            font-size: 11px;
            color: #065f46;
            text-transform: uppercase;
            font-weight: bold;
        }
        .amount-value {
            font-size: 18px;
            font-weight: bold;
            color: #047857;
            margin-top: 4px;
        }
        .footer-table {
            width: 100%;
            margin-top: 24px;
        }
        .footer-table td {
            vertical-align: top;
            font-size: 11px;
            color: #475569;
        }
        .sign-box {
            text-align: right;
        }
        .sign-space {
            height: 55px;
        }
    </style>
</head>
<body>
    <div class="receipt-box">
        <div class="header">
            <div class="school-name">SIKELA — Sistem Keuangan Sekolah</div>
            <div class="doc-title">KUITANSI BUKTI PEMBAYARAN SPP</div>
            <div class="meta">
                No. Transaksi: <strong>{{ $transaksi->kode_transaksi ?? ('TRX-' . $transaksi->id) }}</strong>
            </div>
        </div>

        <table class="info-table">
            <tr>
                <td class="label">Nama Siswa</td>
                <td class="sep">:</td>
                <td>{{ $siswa->nama_lengkap ?? $siswa->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">NIS / NISN</td>
                <td class="sep">:</td>
                <td>{{ $siswa->NIS ?? '-' }} / {{ $siswa->NISN ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tahun Ajaran</td>
                <td class="sep">:</td>
                <td>{{ $transaksi->tahunAjaran->tahun ?? ('Tingkat ' . ($transaksi->tingkat_saat_bayar ?? '-')) }}</td>
            </tr>
            <tr>
                <td class="label">Metode Pembayaran</td>
                <td class="sep">:</td>
                <td>{{ strtoupper($transaksi->metode_pembayaran ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Bayar</td>
                <td class="sep">:</td>
                <td>{{ $transaksi->tanggal_bayar ? \Carbon\Carbon::parse($transaksi->tanggal_bayar)->format('d M Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Status Pembayaran</td>
                <td class="sep">:</td>
                <td>
                    @if(in_array($transaksi->status, ['lunas', 'terverifikasi']))
                        Lunas / Valid
                    @elseif($transaksi->status === 'pending')
                        Menunggu Verifikasi
                    @else
                        {{ ucfirst($transaksi->status ?? 'Ditolak') }}
                    @endif
                </td>
            </tr>
            @if(!empty($transaksi->catatan))
            <tr>
                <td class="label">Catatan</td>
                <td class="sep">:</td>
                <td>{{ $transaksi->catatan }}</td>
            </tr>
            @endif
        </table>

        <div class="amount-box">
            <div class="amount-label">Jumlah Pembayaran Diterima</div>
            <div class="amount-value">Rp {{ number_format($transaksi->nominal_bayar ?? 0, 0, ',', '.') }}</div>
        </div>

        <table class="footer-table">
            <tr>
                <td>
                    Dokumen ini dihasilkan otomatis oleh sistem SIKELA sebagai bukti sah transaksi pembayaran siswa.
                </td>
                <td class="sign-box">
                    <div>Dicetak: {{ now()->format('d M Y H:i') }}</div>
                    <div class="sign-space"></div>
                    <div><strong>Bendahara / Tata Usaha</strong></div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>