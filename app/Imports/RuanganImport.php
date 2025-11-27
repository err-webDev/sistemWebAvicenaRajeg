<?php

namespace App\Imports;

use App\Models\Ruangan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Validation\Rule;

class RuanganImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Ruangan([
            'kode_ruangan'  => strtoupper(trim($row['kode_ruangan'])),
            'nama_ruangan'  => ucwords(trim($row['nama_ruangan'])),
            'kapasitas'     => (int) $row['kapasitas'],
            'status'        => isset($row['status']) ? strtolower(trim($row['status'])) : 'tersedia',
        ]);
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'kode_ruangan' => [
                'required',
                'string',
                'max:20',
                Rule::unique('ruangans', 'kode_ruangan')
            ],
            'nama_ruangan' => 'required|string|max:100',
            'kapasitas' => 'required|integer|min:1|max:100',
            'status' => 'nullable|string|in:tersedia,tidak_tersedia',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'kode_ruangan.required' => 'Kode ruangan wajib diisi',
            'kode_ruangan.unique' => 'Kode ruangan :input sudah terdaftar',
            'nama_ruangan.required' => 'Nama ruangan wajib diisi',
            'kapasitas.required' => 'Kapasitas wajib diisi',
            'kapasitas.min' => 'Kapasitas minimal 1',
            'kapasitas.max' => 'Kapasitas maksimal 100',
            'status.in' => 'Status harus tersedia atau tidak_tersedia',
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }
}