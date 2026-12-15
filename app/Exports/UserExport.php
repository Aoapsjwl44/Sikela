<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(private Builder $query)
    {
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Username', 'Email', 'Role', 'Status', 'Tanggal Dibuat'];
    }

    private int $no = 0;

    public function map($user): array
    {
        $this->no++;

        $roleLabels = [
            'admin' => 'Admin',
            'bendahara' => 'Bendahara',
            'petugas_keuangan' => 'Petugas Keuangan',
            'siswa' => 'Siswa',
        ];

        return [
            $this->no,
            $user->name,
            $user->username ?? '-',
            $user->email,
            $roleLabels[$user->role] ?? ($user->role ?? '-'),
            ucfirst((string) ($user->status ?? '-')),
            optional($user->created_at)->format('d/m/Y H:i') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
