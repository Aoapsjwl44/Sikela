<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Pembayaran SPP</title>
    <style>
        @page { size: A4 portrait; margin: 18mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #1f2937; font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.5; }
        .receipt { border: 1px solid #d1d5db; border-radius: 12px; padding: 28px; }
        .header { border-bottom: 2px solid #059669; padding-bottom: 16px; }
        .school-name { color: #047857; font-size: 19px; font-weight: bold; letter-spacing: .3px; }
        .school-subtitle { color: #6b7280; font-size: 10px; margin-top: 2px; }
        .status { background: #d1fae5; border-radius: 999px; color: #047857; display: inline-block; font-size: 9px; font-weight: bold; padding: 6px 12px; text-transform: uppercase; }
        .title { margin: 26px 0 3px; text-align: center; }
        .title h1 { font-size: 19px; margin: 0; }
        .title p { color: #6b7280; font-size: 10px; margin: 4px 0 0; }
        .meta { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; margin: 20px 0 22px; padding: 12px 15px; }
        .meta-row { padding: 3px 0; }
        .meta-label { color: #6b7280; display: inline-block; width: 35%; }
        .meta-value { font-weight: bold; }
        .section-title { font-size: 12px; font-weight: bold; margin: 0 0 8px; }
        .info-table, .payment-table, .sign-table { border-collapse: collapse; width: 100%; }
        .info-table { margin-bottom: 22px; }
        .info-table td { border-bottom: 1px solid #e5e7eb; padding: 8px 4px; }
        .info-label { color: #6b7280; width: 35%; }
        .payment-table { margin: 8px 0 18px; }
        .payment-table th { background: #ecfdf5; color: #065f46; padding: 10px; text-align: left; }
        .payment-table th:last-child, .payment-table td:last-child { text-align: right; }
        .payment-table td { border-bottom: 1px solid #e5e7eb; padding: 11px 10px; }
        .total { background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; margin-bottom: 25px; padding: 15px 18px; }
        .total-label { color: #047857; font-size: 9px; font-weight: bold; }
        .total-value { color: #047857; font-size: 21px; font-weight: bold; margin-top: 3px; }
        .sign-table { margin-top: 10px; }
        .sign-table td { vertical-align: bottom; }
        .sign-right { text-align: center; width: 38%; }
        .signature-space { height: 65px; }
        .signature-name { border-top: 1px solid #9ca3af; font-weight: bold; padding-top: 7px; }
        .footer { border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 9px; margin-top: 26px; padding-top: 12px; text-align: center; }
    </style>
</head>
<body>
    <div class="receipt">
        <table class="header" style="width: 100%;">
            <tr>
                <td>
                    <div class="school-name">SMK NURUL ISLAM</div>
                    <div class="school-subtitle">Sistem Informasi Keuangan Sekolah</div>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <span class="status">{{ strtoupper($transaksi->status ?? 'lunas') }}</span>
                </td>
            </tr>
        </table>

        <div class="title">
            <h1>KUITANSI PEMBAYARAN</h1>
            <p>Bukti Pembayaran SPP Siswa</p>
        </div>

        <div class="meta">
            <div class="meta-row"><span class="meta-label">Nomor Kuitansi</span><span class="meta-value">{{ $transaksi->nomor_kuitansi ?? 'Belum tersedia' }}</span></div>
            <div class="meta-row"><span class="meta-label">Kode Transaksi</span><span class="meta-value">{{ $transaksi->kode_transaksi ?: 'TRX-' . str_pad((string) $transaksi->id, 6, '0', STR_PAD_LEFT) }}</span></div>
            <div class="meta-row"><span class="meta-label">Tanggal Pembayaran</span><span class="meta-value">{{ $transaksi->tanggal_bayar ? \Carbon\Carbon::parse($transaksi->tanggal_bayar)->format('d-m-Y') : '—' }}</span></div>
        </div>

        <h2 class="section-title">Informasi Siswa</h2>
        <table class="info-table">
            <tr><td class="info-label">NIS / NISN</td><td>{{ $siswa->NIS ?? '—' }} / {{ $siswa->NISN ?? '—' }}</td></tr>
            <tr><td class="info-label">Nama Siswa</td><td><strong>{{ $siswa->nama_lengkap ?? $siswa->nama ?? '—' }}</strong></td></tr>
            <tr><td class="info-label">Kelas</td><td>{{ $siswa->kelas->nama_kelas ?? '—' }}</td></tr>
            <tr><td class="info-label">Tahun Ajaran</td><td>{{ $transaksi->tahunAjaran->tahun ?? ('Tingkat ' . ($transaksi->tingkat_saat_bayar ?? '—')) }}</td></tr>
        </table>

        <h2 class="section-title">Rincian Pembayaran</h2>
        <table class="payment-table">
            <thead><tr><th>Keterangan</th><th>Jumlah</th></tr></thead>
            <tbody><tr><td>Pembayaran SPP · {{ strtoupper($transaksi->metode_pembayaran ?? '—') }}</td><td>Rp {{ number_format((float) ($transaksi->nominal_bayar ?? 0), 0, ',', '.') }}</td></tr></tbody>
        </table>

        <div class="total">
            <div class="total-label">TOTAL PEMBAYARAN</div>
            <div class="total-value">Rp {{ number_format((float) ($transaksi->nominal_bayar ?? 0), 0, ',', '.') }}</div>
        </div>

        <table class="sign-table">
            <tr>
                <td style="color: #6b7280;">Simpan kuitansi ini sebagai bukti pembayaran SPP yang sah.</td>
                <td class="sign-right">
                    <div>Petugas Keuangan</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">{{ $transaksi->petugas->name ?? 'Petugas Keuangan' }}</div>
                </td>
            </tr>
        </table>

        <div class="footer">Dicetak {{ now()->format('d-m-Y H:i') }} · SMK NURUL ISLAM</div>
    </div>
</body>
</html>
