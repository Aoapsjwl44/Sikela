<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan Keuangan - SIKELA</title>
  <style>
    body{font-family:Arial,sans-serif;color:#111;margin:24px;font-size:12px}
    h1{margin:0;font-size:20px} p{margin:4px 0}
    .meta{margin:10px 0 18px;color:#444}
    .kpi{display:flex;gap:16px;flex-wrap:wrap;margin:12px 0 18px}
    .kpi div{border:1px solid #ddd;padding:10px 12px;min-width:160px}
    table{width:100%;border-collapse:collapse} th,td{border:1px solid #ddd;padding:7px 8px;vertical-align:top} th{background:#f5f5f5;text-align:left}
    .right{text-align:right} .muted{color:#555}
    @media print {.no-print{display:none}}
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom:12px;"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
  <h1>Laporan Keuangan</h1>
  <p class="muted">SIKELA - Sistem Informasi Kelola Keuangan & Layanan Sekolah</p>
  <div class="meta">
    <p>Periode: {{ $summary['start'] ? $summary['start']->format('d M Y') . ' - ' . $summary['end']->format('d M Y') : 'Semua tanggal' }}</p>
    <p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
  </div>
  <div class="kpi">
    <div><div class="muted">Total Nominal</div><strong>Rp {{ number_format($summary['total'],0,',','.') }}</strong></div>
    <div><div class="muted">Nominal Lunas</div><strong>Rp {{ number_format($summary['lunas'],0,',','.') }}</strong></div>
    <div><div class="muted">Menunggu Verifikasi</div><strong>Rp {{ number_format($summary['menunggu'],0,',','.') }}</strong></div>
    <div><div class="muted">Jumlah Transaksi</div><strong>{{ number_format($summary['count']) }}</strong></div>
  </div>
  <table>
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Siswa</th><th>NIS</th><th>Kelas</th><th>Tahun Ajaran</th><th class="right">Nominal</th><th>Metode</th><th>Status</th><th>Petugas</th><th>Catatan</th></tr></thead>
    <tbody>
      @forelse($allRows as $t)
      <tr>
        <td>{{ $t->kode_transaksi ?? '-' }}</td>
        <td>{{ optional($t->tanggal_bayar)->format('d/m/Y H:i') }}</td>
        <td>{{ $t->siswa->nama_lengkap ?? '-' }}</td>
        <td>{{ $t->siswa->NIS ?? '-' }}</td>
        <td>{{ $t->siswa->kelas->nama_kelas ?? '-' }}</td>
        <td>{{ $t->tahunAjaran->tahun ?? '-' }}</td>
        <td class="right">Rp {{ number_format((float)$t->nominal_bayar,0,',','.') }}</td>
        <td>{{ $t->metode_pembayaran ?? '-' }}</td>
        <td>{{ $t->status ?? 'lunas' }}</td>
        <td>{{ $t->petugas->name ?? '-' }}</td>
        <td>{{ $t->catatan ?? '-' }}</td>
      </tr>
      @empty
      <tr><td colspan="11">Tidak ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
