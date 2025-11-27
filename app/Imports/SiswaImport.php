<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Validation\Rule;

class SiswaImport implements 
    ToModel, 
    WithHeadingRow, 
    WithValidation, 
    SkipsOnError, 
    SkipsOnFailure,
    WithBatchInserts,
    WithChunkReading
{
    use SkipsErrors, SkipsFailures;

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Cari kelas berdasarkan nama kelas
        $kelas = Kelas::where('nama_kelas', strtoupper(trim($row['nama_kelas'])))->first();

        if (!$kelas) {
            throw new \Exception("Kelas {$row['nama_kelas']} tidak ditemukan");
        }

        return new Siswa([
            'nis'           => trim($row['nis']),
            'nisn'          => trim($row['nisn']),
            'nama_lengkap'  => ucwords(strtolower(trim($row['nama_lengkap']))),
            'kelas_id'      => $kelas->id,
            'jenis_kelamin' => strtoupper(trim($row['jenis_kelamin'])),
        ]);
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'nis' => [
                'required',
                'string',
                'max:20',
                Rule::unique('siswas', 'nis')
            ],
            'nisn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('siswas', 'nisn')
            ],
            'nama_lengkap' => 'required|string|max:100',
            'nama_kelas' => 'required|string|exists:kelas,nama_kelas',
            'jenis_kelamin' => 'required|string|in:L,P',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'nis.required' => 'NIS wajib diisi',
            'nis.unique' => 'NIS :input sudah terdaftar',
            'nisn.required' => 'NISN wajib diisi',
            'nisn.unique' => 'NISN :input sudah terdaftar',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'nama_kelas.required' => 'Nama kelas wajib diisi',
            'nama_kelas.exists' => 'Kelas :input tidak ditemukan',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan)',
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }

    /**
     * Batch insert untuk performa lebih baik
     */
    public function batchSize(): int
    {
        return 500;
    }

    /**
     * Chunk reading untuk file besar
     */
    public function chunkSize(): int
    {
        return 500;
    }
}