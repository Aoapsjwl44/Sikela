<?php

namespace App\Imports;

use App\Models\Guru;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GuruImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
        $required = ['nama', 'jk', 'status'];
        $missing = array_values(array_diff($required, $firstRowKeys));

        if (! empty($missing)) {
            $this->errors[] = 'Header wajib tidak ditemukan: ' . implode(', ', $missing) . '. Gunakan template import.';
            return;
        }

        $valid = [];
        $seenNip = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2; // baris 1 = heading

            $data = [
                'nip' => trim((string) ($row['nip'] ?? '')) ?: null,
                'nama' => trim((string) ($row['nama'] ?? '')),
                'jk' => trim((string) ($row['jk'] ?? '')),
                'telepon' => trim((string) ($row['telepon'] ?? '')) ?: null,
                'tempat_Lahir' => trim((string) ($row['tempat_lahir'] ?? '')) ?: null,
                'tgl_lhr' => trim((string) ($row['tgl_lahir'] ?? '')) ?: null,
                'status' => trim((string) ($row['status'] ?? '')),
                'alamat' => trim((string) ($row['alamat'] ?? '')) ?: null,
            ];

            $v = Validator::make($data, [
                'nip' => ['nullable', 'string', 'max:30'],
                'nama' => ['required', 'string', 'max:150'],
                'jk' => ['required', 'in:Laki-laki,Perempuan'],
                'telepon' => ['nullable', 'string', 'max:20'],
                'tempat_Lahir' => ['nullable', 'string', 'max:100'],
                'tgl_lhr' => ['nullable', 'date'],
                'status' => ['required', 'in:Aktif,Nonaktif'],
                'alamat' => ['nullable', 'string'],
            ]);

            if ($v->fails()) {
                $this->errors[] = "Baris {$line}: " . implode(' ', $v->errors()->all());
                continue;
            }

            if (! empty($data['nip'])) {
                if (isset($seenNip[$data['nip']])) {
                    $this->errors[] = "Baris {$line}: NIP {$data['nip']} duplikat di dalam file.";
                    continue;
                }
                $seenNip[$data['nip']] = true;

                if (Guru::where('nip', $data['nip'])->exists()) {
                    $this->errors[] = "Baris {$line}: NIP {$data['nip']} sudah terdaftar.";
                    continue;
                }
            }

            $valid[] = $data;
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
                Guru::create($row);
            }
        });

        $this->importedCount = count($valid);
    }
}