<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa - SIKELA</title>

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
  <h1>Data Siswa</h1>
  <p class="meta">SIKELA &bull; Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}</p>
  @if(!empty(array_filter($filters ?? [])))
  <div class="filters">
    <strong>Filter:</strong>
    @if(!empty($filters['q'])) <span>Pencarian: {{ $filters['q'] }}</span>@endif
    @if(!empty($filters['kelas_id'])) <span>Kelas ID: {{ $filters['kelas_id'] }}</span>@endif
    @if(!empty($filters['jenis_kelamin'])) <span>Jenis Kelamin: {{ $filters['jenis_kelamin'] }}</span>@endif
    @if(!empty($filters['status'])) <span>Status: {{ $filters['status'] }}</span>@endif
  </div>
  @endif
  <table>
    <thead>
      <tr>
        <th style="width:28px;">No</th>
        <th>NISN</th>
        <th>NIS</th>
        <th>Nama Lengkap</th>
        <th>Jenis Kelamin</th>
        <th>Kelas</th>
        <th>Tingkat</th>
        <th>Tahun Ajaran</th>
        <th>Nama Wali</th>
        <th>No HP Wali</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($items as $i => $siswa)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $siswa->NISN }}</td>
        <td>{{ $siswa->NIS }}</td>
        <td>{{ $siswa->nama_lengkap }}</td>
        <td>{{ $siswa->jenis_kelamin }}</td>
        <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
        <td>{{ $siswa->tingkat->nama_tingkat ?? '-' }}</td>
        <td>{{ $siswa->tahunAjaran->tahun ?? '-' }}</td>
        <td>{{ $siswa->nama_wali }}</td>
        <td>{{ $siswa->no_hp_wali ?? '-' }}</td>
        <td>{{ $siswa->status }}</td>
      </tr>
      @empty
      <tr><td colspan="11" style="text-align:center; padding:12px;">Tidak ada data siswa.</td></tr>
      @endforelse
    </tbody>
  </table>
  <p class="summary"><strong>Total data:</strong> {{ $items->count() }} siswa</p>
  <div class="footer">Dokumen ini dihasilkan otomatis oleh SIKELA.</div>
</body>
</html>
