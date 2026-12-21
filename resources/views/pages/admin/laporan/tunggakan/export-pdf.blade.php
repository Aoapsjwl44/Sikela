<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Laporan Pengeluaran - SIKELA</title>
<style>
  *{box-sizing:border-box;} body{font-family:DejaVu Sans,Arial,sans-serif;font-size:10px;color:#1f2937;margin:0;padding:16px;}
  h1{margin:0 0 4px 0;font-size:16px;color:#991b1b;} .meta{margin:0 0 12px 0;color:#4b5563;font-size:9px;}
  .filters{margin:0 0 10px 0;padding:8px 10px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:4px;font-size:9px;}
  .filters span{display:inline-block;margin-right:12px;margin-bottom:2px;}
  table{width:100%;border-collapse:collapse;} th,td{border:1px solid #d1d5db;padding:5px 6px;vertical-align:top;}
  th{background:#fef2f2;color:#991b1b;font-weight:700;text-align:left;} tr:nth-child(even){background:#f9fafb;}
  .text-right{text-align:right;} .summary{margin-top:10px;font-size:9px;} .summary strong{color:#991b1b;}
  .footer{margin-top:14px;font-size:8px;color:#6b7280;text-align:right;}
</style></head><body>
<h1>Laporan Pengeluaran</h1>
<p class="meta">SIKELA &bull; Sumber: Kas Bendahara &bull; Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}</p>
<div class="filters"><strong>Periode:</strong> <span>{{ $normalized['start'] ? $normalized['start']->format('d/m/Y') . ' s/d ' . $normalized['end']->format('d/m/Y') : 'Semua tanggal' }}</span>
@if(!empty($normalized['q'])) <span>Pencarian: {{ $normalized['q'] }}</span>@endif
</div>
<table><thead><tr><th style="width:28px;">No</th><th>Kode Transaksi</th><th>Tanggal</th><th>Keterangan</th><th class="text-right">Nominal (Rp)</th></tr></thead><tbody>
@forelse($rows as $i => $row)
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
<p class="footer">Dokumen ini dihasilkan otomatis oleh SIKELA.</p>
</body></html>