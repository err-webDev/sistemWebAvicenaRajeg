<?php

namespace App\Imports;

use App\Models\Jurusan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Validation\Rule;

class JurusanImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Jurusan([
            'kode_jurusan'  => strtoupper(trim($row['kode_jurusan'])),
            'nama_jurusan'  => ucwords(strtolower(trim($row['nama_jurusan']))),
            'deskripsi'     => $row['deskripsi'] ?? null,
        ]);
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'kode_jurusan' => [
                'required',
                'string',
                'max:10',
                Rule::unique('jurusans', 'kode_jurusan')
            ],
            'nama_jurusan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'kode_jurusan.required' => 'Kode jurusan wajib diisi',
            'kode_jurusan.unique' => 'Kode jurusan :input sudah terdaftar',
            'nama_jurusan.required' => 'Nama jurusan wajib diisi',
        ];
    }

    /**
     * Starting row (after header)
     */
    public function headingRow(): int
    {
        return 1;
    }
}