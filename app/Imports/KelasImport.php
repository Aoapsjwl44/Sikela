<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KelasImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public int $importedCount = 0;

    /** @var array<int, string> */
    public array $errors = [];

    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            $this->errors[] = 'File kosong atau tidak memiliki baris data.';
            return;
        }

        $firstRowKeys = array_keys($rows->first()->toArray());
        $required = ['nama_kelas', 'status'];
        $missing = array_values(array_diff($required, $firstRowKeys));

        if (! empty($missing)) {
            $this->errors[] = 'Header wajib tidak ditemukan: ' . implode(', ', $missing) . '. Gunakan template import.';
            return;
        }

        $valid = [];
        $seen = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2; // baris 1 = heading

            $data = [
                'nama_kelas' => trim((string) ($row['nama_kelas'] ?? '')),
                'tingkat_kelas' => strtoupper(trim((string) ($row['tingkat_kelas'] ?? ''))),
                'tahun_ajaran' => trim((string) ($row['tahun_ajaran'] ?? '')) ?: null,
                'status' => trim((string) ($row['status'] ?? '')),
            ];

            // Kompatibilitas format lama: "X PPLG 1" (dengan/ tanpa kolom tingkat terpisah).
            if (preg_match('/^(XII|XI|X)\s+(.+)$/i', $data['nama_kelas'], $m)) {
                if ($data['tingkat_kelas'] === '') {
                    $data['tingkat_kelas'] = strtoupper($m[1]);
                }
                $data['nama_kelas'] = trim($m[2]);
            }

            $v = Validator::make($data, [
                'nama_kelas' => ['required', 'string', 'max:100'],
                'tingkat_kelas' => ['required', 'string', 'in:X,XI,XII'],
                'tahun_ajaran' => ['nullable', 'string', 'max:20'],
                'status' => ['required', 'in:Aktif,Nonaktif'],
            ], [
                'tingkat_kelas.required' => 'Tingkat kelas wajib diisi (X, XI, atau XII).',
                'tingkat_kelas.in' => 'Tingkat kelas harus X, XI, atau XII.',
            ]);

            if ($v->fails()) {
                $this->errors[] = "Baris {$line}: " . implode(' ', $v->errors()->all());
                continue;
            }

            $dupKey = strtolower($data['nama_kelas'] . '|' . $data['tingkat_kelas'] . '|' . ($data['tahun_ajaran'] ?? ''));
            if (isset($seen[$dupKey])) {
                $this->errors[] = "Baris {$line}: kombinasi kelas/tingkat/tahun ajaran duplikat di file.";
                continue;
            }
            $seen[$dupKey] = true;

            $ta = $data['tahun_ajaran']
                ? TahunAjaran::where('tahun', $data['tahun_ajaran'])->first()
                : TahunAjaran::where('is_active', true)->first();

            $valid[] = [
                'nama_kelas' => $data['nama_kelas'],
                'tingkat_kelas' => $data['tingkat_kelas'],
                'tahun_ajaran_id' => $ta?->id,
                'tahun_ajaran' => $ta?->tahun ?? ($data['tahun_ajaran'] ?: '-'),
                'status' => $data['status'],
            ];
        }

        if (! empty($this->errors)) {
            return;
        }

        if (empty($valid)) {
            $this->errors[] = 'Tidak ada baris data valid yang ditemukan.';
            return;
        }

        DB::transaction(function () use ($valid) {
            foreach ($valid as $row) {
                Kelas::create($row);
            }
        });

        $this->importedCount = count($valid);
    }
}