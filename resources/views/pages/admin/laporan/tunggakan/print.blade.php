<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan Tunggakan - SIKELA</title>
  <style>
    body{font-family:Arial,sans-serif;color:#111;margin:24px;font-size:12px}
    h1{margin:0;font-size:20px} p{margin:4px 0} .meta{margin:10px 0 18px;color:#444}
    .kpi{display:flex;gap:16px;flex-wrap:wrap;margin:12px 0 18px}
    .kpi div{border:1px solid #ddd;padding:10px 12px;min-width:160px}
    table{width:100%;border-collapse:collapse} th,td{border:1px solid #ddd;padding:7px 8px;vertical-align:top} th{background:#f5f5f5;text-align:left}
    .right{text-align:right} .muted{color:#555}
    @media print {.no-print{display:none}}
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom:12px;"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
  <h1>Laporan Tunggakan</h1>
  <p class="muted">SIKELA - Sistem Informasi Kelola Keuangan & Layanan Sekolah</p>
  <div class="meta"><p>Dicetak: {{ now()->format('d M Y H:i') }}</p></div>
  <div class="kpi">
    <div><div class="muted">Estimasi Total Tunggakan</div><strong>Rp {{ number_format($summary['total_nominal'],0,',','.') }}</strong></div>
    <div><div class="muted">Item Tunggakan</div><strong>{{ number_format($summary['jumlah_tunggakan']) }}</strong></div>
    <div><div class="muted">Siswa Menunggak</div><strong>{{ number_format($summary['jumlah_siswa_menunggak']) }}</strong></div>
  </div>
  <table>
    <thead><tr><th>Siswa</th><th>NIS</th><th>Kelas</th><th>Tingkat</th><th>Tahun Ajaran</th><th>Periode</th><th class="right">Nominal Acuan</th><th>Status</th></tr></thead>
    <tbody>
      @forelse($rows as $r)
      <tr><td>{{ $r['nama'] ?? '-' }}</td><td>{{ $r['nis'] ?? '-' }}</td><td>{{ $r['kelas'] ?? '-' }}</td><td>{{ $r['tingkat'] ?? '-' }}</td><td>{{ $r['tahun_ajaran'] ?? '-' }}</td><td>{{ $r['periode'] ?? 'Tahunan' }}</td><td class="right">Rp {{ number_format((float) ($r['nominal'] ?? 0),0,',','.') }}</td><td>{{ $r['status'] ?? '-' }}</td></tr>
      @empty
      <tr><td colspan="8">Tidak ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
