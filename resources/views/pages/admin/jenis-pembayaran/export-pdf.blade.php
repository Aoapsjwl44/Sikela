<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Data Jenis Pembayaran - SIKELA</title>
<style>
  *{ box-sizing:border-box; }
  body{ font-family: DejaVu Sans, Arial, sans-serif; font-size:10px; color:#1f2937; margin:0; padding:16px; }
  h1{ margin:0 0 4px 0; font-size:16px; color:#065f46; }
  .meta{ margin:0 0 12px 0; color:#4b5563; font-size:9px; }
  table{ width:100%; border-collapse:collapse; }
  th,td{ border:1px solid #d1d5db; padding:5px 6px; vertical-align:top; }
  th{ background:#ecfdf5; color:#065f46; font-weight:700; text-align:left; }
  tr:nth-child(even){ background:#f9fafb; }
  .text-right{ text-align:right; }
  .summary{ margin-top:10px; font-size:9px; }
  .summary strong{ color:#065f46; }
  .footer{ margin-top:14px; font-size:8px; color:#6b7280; text-align:right; }
</style>
</head><body>
<h1>Data Jenis Pembayaran (Tarif SPP Tahunan per Kelas)</h1>
<p class="meta">SIKELA &bull; Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}@if(!empty($selectedTahunAjaran?->tahun)) &bull; Tahun Ajaran: {{ $selectedTahunAjaran->tahun }}@endif</p>
<table><thead><tr><th style="width:28px;">No</th><th>Kelas</th><th>Tingkat</th><th>Tahun Ajaran</th><th>Jenis Pembayaran</th><th>Nominal SPP</th><th>Jumlah Siswa Aktif</th></tr></thead><tbody>
@forelse($items as $i => $row)
<tr>
  <td>{{ $i+1 }}</td>
  <td>{{ $row->nama_kelas ?? '-' }}</td>
  <td>{{ $row->tingkat_kelas ?? '-' }}</td>
  <td>{{ $row->tahun_ajaran ?? '-' }}</td>
  <td>SPP Tahunan</td>
  <td class="text-right">Rp {{ number_format((float)($row->nominal ?? 0), 0, ',', '.') }}</td>
  <td class="text-right">{{ (int)($row->siswa_aktif_count ?? 0) }}</td>
</tr>
@empty
<tr><td colspan="7" style="text-align:center;padding:12px;">Tidak ada data jenis pembayaran.</td></tr>
@endforelse
</tbody></table>
<p class="summary"><strong>Total kelas:</strong> {{ $items->count() }} &nbsp;|&nbsp; <strong>Total siswa aktif:</strong> {{ $items->sum('siswa_aktif_count') }}</p>
<div class="footer">Dokumen ini dihasilkan otomatis oleh SIKELA.</div>
</body></html>
