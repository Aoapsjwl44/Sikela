<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan Data Siswa - SIKELA</title>
  <style>
    body{font-family:Arial,sans-serif;color:#111;margin:24px;font-size:12px}
    h1{margin:0;font-size:20px} p{margin:4px 0} .meta{margin:10px 0 18px;color:#444}
    .kpi{display:flex;gap:16px;flex-wrap:wrap;margin:12px 0 18px}
    .kpi div{border:1px solid #ddd;padding:10px 12px;min-width:140px}
    table{width:100%;border-collapse:collapse} th,td{border:1px solid #ddd;padding:7px 8px;vertical-align:top} th{background:#f5f5f5;text-align:left}
    .muted{color:#555}
    @media print {.no-print{display:none}}
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom:12px;"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
  <h1>Laporan Data Siswa</h1>
  <p class="muted">SIKELA - Sistem Informasi Kelola Keuangan & Layanan Sekolah</p>
  <div class="meta"><p>Dicetak: {{ now()->format('d M Y H:i') }}</p></div>
  <div class="kpi">
    <div><div class="muted">Total Siswa</div><strong>{{ number_format($summary['total']) }}</strong></div>
    <div><div class="muted">Aktif</div><strong>{{ number_format($summary['aktif']) }}</strong></div>
    <div><div class="muted">Nonaktif/Pindah</div><strong>{{ number_format($summary['nonaktif'] + $summary['pindah']) }}</strong></div>
    <div><div class="muted">Lulus</div><strong>{{ number_format($summary['lulus']) }}</strong></div>
  </div>
  <table>
    <thead><tr><th>Nama</th><th>NIS</th><th>NISN</th><th>Kelas</th><th>Tahun Ajaran</th><th>Status</th><th>Wali</th><th>No. HP Wali</th></tr></thead>
    <tbody>
      @forelse($allRows as $s)
      <tr>
        <td>{{ $s->nama_lengkap }}</td>
        <td>{{ $s->NIS }}</td>
        <td>{{ $s->NISN }}</td>
        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
        <td>{{ $s->tahunAjaran->tahun ?? '-' }}</td>
        <td>{{ $s->status }}</td>
        <td>{{ $s->nama_wali }}</td>
        <td>{{ $s->no_hp_wali }}</td>
      </tr>
      @empty
      <tr><td colspan="8">Tidak ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
