<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Laporan Pengeluaran - SIKELA</title>
<style>
  *{box-sizing:border-box;} body{font-family:Arial,sans-serif;font-size:11px;color:#1f2937;margin:0;padding:20px;}
  h1{margin:0 0 4px 0;font-size:18px;color:#991b1b;} .meta{margin:0 0 14px 0;color:#4b5563;font-size:10px;}
  .filters{margin:0 0 12px 0;padding:8px 10px;background:#f8fafc;border:1px solid #e5e7eb;font-size:10px;}
  table{width:100%;border-collapse:collapse;} th,td{border:1px solid #d1d5db;padding:6px 7px;vertical-align:top;}
  th{background:#fef2f2;color:#991b1b;text-align:left;} tr:nth-child(even){background:#f9fafb;}
  .text-right{text-align:right;} .summary{margin-top:10px;font-size:10px;} .no-print{margin-bottom:12px;}
  @media print{.no-print{display:none;} body{padding:0;}}
</style></head><body>
<div class="no-print"><button onclick="window.print()" style="padding:8px 14px;border:1px solid #991b1b;background:#dc2626;color:#fff;border-radius:6px;cursor:pointer;">Cetak</button></div>
<h1>Laporan Pengeluaran</h1>
<p class="meta">SIKELA &bull; Sumber: Kas Bendahara &bull; Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
<div class="filters"><strong>Periode:</strong> {{ ($normalized['start'] ?? null) ? $normalized['start']->format('d/m/Y') . ' s/d ' . $normalized['end']->format('d/m/Y') : 'Semua tanggal' }}
@if(!empty($normalized['q'])) &nbsp;|&nbsp; <strong>Pencarian:</strong> {{ $normalized['q'] }} @endif
</div>
<table><thead><tr><th style="width:32px;">No</th><th>Kode Transaksi</th><th>Tanggal</th><th>Keterangan</th><th class="text-right">Nominal (Rp)</th></tr></thead><tbody>
@forelse(($allRows ?? $rows) as $i => $row)
<tr>
  <td>{{ $i+1 }}</td>
  <td>{{ $row->kode_transaksi ?? '-' }}</td>
  <td>{{ $row->tanggal_transaksi ? \Carbon\Carbon::parse($row->tanggal_transaksi)->format('d/m/Y') : '-' }}</td>
  <td>{{ $row->keterangan ?? '-' }}</td>
  <td class="text-right">Rp {{ number_format((float) $row->nominal, 0, ',', '.') }}</td>
</tr>
@empty
<tr><td colspan="5" style="text-align:center;padding:12px;">Tidak ada data pengeluaran.</td></tr>
@endforelse
</tbody></table>
<p class="summary"><strong>Total Pengeluaran:</strong> Rp {{ number_format((float)($summary['total'] ?? 0),0,',','.') }} &nbsp;|&nbsp; <strong>Jumlah Transaksi:</strong> {{ number_format((int)($summary['count'] ?? 0)) }}</p>
</body></html>