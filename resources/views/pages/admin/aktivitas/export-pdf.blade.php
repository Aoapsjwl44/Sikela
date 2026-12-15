<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Log Aktivitas' }} - SIKELA</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1f2937; margin: 0; padding: 18px; }
        .header { border-bottom: 2px solid #047857; padding-bottom: 10px; margin-bottom: 12px; }
        h1 { margin: 0 0 4px 0; font-size: 16px; color: #065f46; }
        .meta { margin: 0; color: #4b5563; font-size: 9px; }
        .filters { margin: 0 0 12px 0; padding: 8px 10px; background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 9px; }
        .filters span { display: inline-block; margin-right: 12px; margin-bottom: 2px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px 6px; vertical-align: top; }
        th { background: #ecfdf5; color: #065f46; font-weight: 700; text-align: left; font-size: 9px; }
        tr:nth-child(even) { background: #f9fafb; }
        .summary { margin-top: 10px; font-size: 9px; color: #374151; }
        .summary strong { color: #065f46; }
        .footer { margin-top: 14px; font-size: 8px; color: #6b7280; text-align: right; border-top: 1px solid #e5e7eb; padding-top: 6px; }
    </style>
</head>
<body>
    @php
        $filterValues = collect($filters ?? []);
        $categoryValue = $filterValues->get('category');
        $actionValue = $filterValues->get('action');
        $startDate = $filterValues->get('start_date');
        $endDate = $filterValues->get('end_date');
        $categoryLabel = is_string($categoryValue) && $categoryValue !== ''
            ? (\App\Models\ActivityLog::CATEGORY_LABELS[$categoryValue] ?? $categoryValue)
            : '';
        $actionLabel = is_string($actionValue) && $actionValue !== ''
            ? (\App\Models\ActivityLog::ACTION_LABELS[$actionValue] ?? $actionValue)
            : '';
        $startLabel = $startDate instanceof \Illuminate\Support\Carbon ? $startDate->format('d/m/Y') : (is_string($startDate) ? $startDate : '');
        $endLabel = $endDate instanceof \Illuminate\Support\Carbon ? $endDate->format('d/m/Y') : (is_string($endDate) ? $endDate : '');
    @endphp

    <div class="header">
        <h1>{{ $title ?? 'Log Aktivitas' }}</h1>
        <p class="meta">SIKELA &bull; Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }} WIB</p>
    </div>

    @if(($filters['q'] ?? '') !== '' || $categoryLabel !== '' || $actionLabel !== '' || $startLabel !== '' || $endLabel !== '')
        <div class="filters">
            <strong>Filter aktif:</strong>
            @if(($filters['q'] ?? '') !== '') <span>Pencarian: {{ $filters['q'] }}</span>@endif
            @if($categoryLabel !== '') <span>Kategori: {{ $categoryLabel }}</span>@endif
            @if($actionLabel !== '') <span>Aksi: {{ $actionLabel }}</span>@endif
            @if($startLabel !== '') <span>Dari: {{ $startLabel }}</span>@endif
            @if($endLabel !== '') <span>Sampai: {{ $endLabel }}</span>@endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 95px;">Waktu</th>
                <th style="width: 120px;">Pengguna</th>
                <th style="width: 85px;">Kategori</th>
                <th style="width: 70px;">Aksi</th>
                <th>Deskripsi</th>
                <th style="width: 85px;">Alamat IP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $index => $log)
                <tr>
                    <td style="text-align:center;">{{ $index + 1 }}</td>
                    <td>{{ $log->created_at?->format('d/m/Y H:i:s') ?? '-' }}</td>
                    <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                    <td>{{ $log->categoryLabel() }}</td>
                    <td>{{ $log->actionLabel() }}</td>
                    <td>{{ $log->description ?? '-' }}</td>
                    <td>{{ $log->ip_address ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 14px; color: #6b7280;">Tidak ada data aktivitas untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary"><strong>Total data:</strong> {{ $items->count() }} aktivitas</p>
    <div class="footer">Dokumen ini dihasilkan otomatis oleh SIKELA.</div>
</body>
</html>
