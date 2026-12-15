<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Kelas - SIKELA</title>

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

</head>
<body>
  <h1>Data Kelas</h1>
  <p class="meta">SIKELA &bull; Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}</p>
  @if(!empty(array_filter($filters ?? [])))
  <div class="filters">
    <strong>Filter:</strong>
    @if(!empty($filters['q'])) <span>Pencarian: {{ $filters['q'] }}</span>@endif
    @if(!empty($filters['status'])) <span>Status: {{ $filters['status'] }}</span>@endif
    @if(!empty($filters['tingkat_kelas'])) <span>Tingkat: {{ $filters['tingkat_kelas'] }}</span>@endif
  </div>
  @endif
  <table>
    <thead>
      <tr>
        <th style="width:28px;">No</th>
        <th>Nama Kelas</th>
        <th>Tingkat</th>
        <th>Tahun Ajaran</th>
        <th>Jumlah Siswa</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($items as $i => $kelas)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $kelas->nama_kelas }}</td>
        <td>{{ $kelas->tingkat_kelas }}</td>
        <td>{{ $kelas->tahunAjaran->tahun ?? ($kelas->tahun_ajaran ?? '-') }}</td>
        <td class="text-right">{{ $kelas->siswa_count ?? $kelas->siswa()->count() }}</td>
        <td>{{ $kelas->status ?? '-' }}</td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center; padding:12px;">Tidak ada data kelas.</td></tr>
      @endforelse
    </tbody>
  </table>
  <p class="summary"><strong>Total data:</strong> {{ $items->count() }} kelas</p>
  <div class="footer">Dokumen ini dihasilkan otomatis oleh SIKELA.</div>
</body>
</html>
