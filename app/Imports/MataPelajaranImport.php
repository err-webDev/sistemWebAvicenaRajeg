<?php

namespace App\Imports;

use App\Models\MataPelajaran;
use App\Models\Jurusan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Validation\Rule;

class MataPelajaranImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Jika ada kode jurusan, cari jurusannya
        $jurusanId = null;
        if (!empty($row['kode_jurusan'])) {
            $jurusan = Jurusan::where('kode_jurusan', strtoupper(trim($row['kode_jurusan'])))->first();
            if ($jurusan) {
                $jurusanId = $jurusan->id;
            }
        }

        return new MataPelajaran([
            'kode_mapel'    => strtoupper(trim($row['kode_mapel'])),
            'nama_mapel'    => ucwords(strtolower(trim($row['nama_mapel']))),
            'durasi_ujian'  => isset($row['durasi_ujian']) ? (int) $row['durasi_ujian'] : 90,
            'jurusan_id'    => $jurusanId,
        ]);
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_pelajarans', 'kode_mapel')
            ],
            'nama_mapel' => 'required|string|max:100',
            'durasi_ujian' => 'nullable|integer|min:30|max:240',
            'kode_jurusan' => 'nullable|string|exists:jurusans,kode_jurusan',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi',
            'kode_mapel.unique' => 'Kode mata pelajaran :input sudah terdaftar',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi',
            'durasi_ujian.min' => 'Durasi ujian minimal 30 menit',
            'durasi_ujian.max' => 'Durasi ujian maksimal 240 menit',
            'kode_jurusan.exists' => 'Kode jurusan :input tidak ditemukan',
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }
}