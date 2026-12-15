<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Data Tunggakan - SIKELA</title>
<style>
  *{ box-sizing:border-box; }
  body{ font-family: DejaVu Sans, Arial, sans-serif; font-size:10px; color:#1f2937; margin:0; padding:16px; }
  h1{ margin:0 0 4px 0; font-size:16px; color:#065f46; }
  .meta{ margin:0 0 12px 0; color:#4b5563; font-size:9px; }
  .filters{ margin:0 0 10px 0; padding:8px 10px; background:#f8fafc; border:1px solid #e5e7eb; border-radius:4px; font-size:9px; }
  .filters span{ display:inline-block; margin-right:12px; margin-bottom:2px; }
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
<h1>Data Tunggakan SPP</h1>
<p class="meta">SIKELA &bull; Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}</p>
@if(!empty(array_filter($filters ?? [])))
<div class="filters"><strong>Filter:</strong>
  @if(!empty($filters['tahun_ajaran_id'])) <span>Tahun Ajaran ID: {{ $filters['tahun_ajaran_id'] }}</span>@endif
  @if(!empty($filters['kelas_id'])) <span>Kelas ID: {{ $filters['kelas_id'] }}</span>@endif
  @if(!empty($filters['bulan_saat_bayar'])) <span>Bulan: {{ ucfirst($filters['bulan_saat_bayar']) }}</span>@endif
  @if(!empty($filters['q'])) <span>Pencarian: {{ $filters['q'] }}</span>@endif
</div>
@endif
<table><thead><tr><th style="width:28px;">No</th><th>Nama Siswa</th><th>NIS</th><th>Kelas</th><th>Tingkat</th><th>Tahun Ajaran</th><th>Bulan</th><th>Nominal (Rp)</th><th>Status</th></tr></thead><tbody>
@forelse($rows as $i => $row)
<tr>
  <td>{{ $i+1 }}</td>
  <td>{{ $row['nama'] ?? '-' }}</td>
  <td>{{ $row['nis'] ?? '-' }}</td>
  <td>{{ $row['kelas'] ?? '-' }}</td>
  <td>{{ $row['tingkat'] ?? '-' }}</td>
  <td>{{ $row['tahun_ajaran'] ?? '-' }}</td>
  <td>{{ ucfirst((string)($row['bulan'] ?? '-')) }}</td>
  <td class="text-right">Rp {{ number_format((float)($row['nominal'] ?? 0), 0, ',', '.') }}</td>
  <td>{{ $row['status'] ?? '-' }}</td>
</tr>
@empty
<tr><td colspan="9" style="text-align:center;padding:12px;">Tidak ada data tunggakan.</td></tr>
@endforelse
</tbody></table>
<p class="summary"><strong>Total nominal:</strong> Rp {{ number_format((float)($summary['total_nominal'] ?? 0), 0, ',', '.') }} &nbsp;|&nbsp; <strong>Jumlah tunggakan:</strong> {{ $summary['jumlah_tunggakan'] ?? 0 }} &nbsp;|&nbsp; <strong>Siswa menunggak:</strong> {{ $summary['jumlah_siswa_menunggak'] ?? 0 }}</p>
<div class="footer">Dokumen ini dihasilkan otomatis oleh SIKELA.</div>
</body></html>