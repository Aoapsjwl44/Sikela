<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Riwayat Transaksi SPP - SIKELA</title>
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
<h1>Riwayat Transaksi SPP</h1>
<p class="meta">SIKELA &bull; Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}</p>
@if(!empty(array_filter($filters ?? [])))
<div class="filters"><strong>Filter:</strong>
  @if(!empty($filters['periode'])) <span>Periode: {{ $filters['periode'] }}</span>@endif
  @if(!empty($filters['start_date'])) <span>Dari: {{ $filters['start_date'] }}</span>@endif
  @if(!empty($filters['end_date'])) <span>Sampai: {{ $filters['end_date'] }}</span>@endif
  @if(!empty($filters['status'])) <span>Status: {{ $filters['status'] }}</span>@endif
  @if(!empty($filters['metode_pembayaran'])) <span>Metode: {{ $filters['metode_pembayaran'] }}</span>@endif
  @if(!empty($filters['q'])) <span>Pencarian: {{ $filters['q'] }}</span>@endif
</div>
@endif
<table><thead><tr><th style="width:24px;">No</th><th>Kode</th><th>Tanggal Bayar</th><th>Nama Siswa</th><th>NIS</th><th>Kelas</th><th>Bulan</th><th>Tahun Ajaran</th><th>Nominal (Rp)</th><th>Metode</th><th>Status</th><th>Petugas</th></tr></thead><tbody>
@forelse($items as $i => $t)
<tr>
  <td>{{ $i+1 }}</td>
  <td>{{ $t->kode_transaksi ?? '-' }}</td>
  <td>{{ optional($t->tanggal_bayar)->format('d/m/Y H:i') ?? '-' }}</td>
  <td>{{ $t->siswa->nama_lengkap ?? '-' }}</td>
  <td>{{ $t->siswa->NIS ?? '-' }}</td>
  <td>{{ $t->siswa->kelas->nama_kelas ?? '-' }}</td>
  <td>{{ $t->bulan_saat_bayar ?? '-' }}</td>
  <td>{{ $t->tahunAjaran->tahun ?? '-' }}</td>
  <td class="text-right">Rp {{ number_format((float)$t->nominal_bayar, 0, ',', '.') }}</td>
  <td>{{ $t->metode_pembayaran ?? '-' }}</td>
  <td>{{ match($t->status ?? 'lunas') { 'lunas' => 'Lunas', 'menunggu_verifikasi' => 'Menunggu Verifikasi', 'ditolak' => 'Ditolak', default => ucfirst(str_replace('_',' ',(string)$t->status)) } }}</td>
  <td>{{ $t->petugas->name ?? '-' }}</td>
</tr>
@empty
<tr><td colspan="12" style="text-align:center;padding:12px;">Tidak ada data transaksi.</td></tr>
@endforelse
</tbody></table>
<p class="summary"><strong>Total transaksi:</strong> {{ $items->count() }} &nbsp;|&nbsp; <strong>Total masuk (lunas):</strong> Rp {{ number_format((float)($summary['total_masuk'] ?? 0), 0, ',', '.') }}</p>
<div class="footer">Dokumen ini dihasilkan otomatis oleh SIKELA.</div>
</body></html>