<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Jurusan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class KelasImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Cari jurusan berdasarkan kode
        $jurusan = Jurusan::where('kode_jurusan', strtoupper(trim($row['kode_jurusan'])))->first();

        if (!$jurusan) {
            throw new \Exception("Jurusan dengan kode {$row['kode_jurusan']} tidak ditemukan");
        }

        return new Kelas([
            'jurusan_id'    => $jurusan->id,
            'nama_kelas'    => strtoupper(trim($row['nama_kelas'])),
            'tingkat'       => (int) $row['tingkat'],
            'kapasitas'     => isset($row['kapasitas']) ? (int) $row['kapasitas'] : 36,
        ]);
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'kode_jurusan' => 'required|string|exists:jurusans,kode_jurusan',
            'nama_kelas' => 'required|string|max:50',
            'tingkat' => 'required|integer|in:10,11,12',
            'kapasitas' => 'nullable|integer|min:1|max:50',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'kode_jurusan.required' => 'Kode jurusan wajib diisi',
            'kode_jurusan.exists' => 'Kode jurusan :input tidak ditemukan',
            'nama_kelas.required' => 'Nama kelas wajib diisi',
            'tingkat.required' => 'Tingkat kelas wajib diisi',
            'tingkat.in' => 'Tingkat kelas harus 10, 11, atau 12',
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }
}