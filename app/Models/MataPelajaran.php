<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Jurusan;
use App\Models\JadwalUjian;
use App\Models\Guru;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajarans';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'durasi_ujian',
        'jurusan_id',
        'jenis',
    ];

    protected $casts = [
        'durasi_ujian' => 'integer'
    ];

    /**
     * Relationship: Mata Pelajaran diampu oleh BANYAK Guru
     * Perbaikan: Menggunakan belongsToMany, bukan hasMany
     */
    public function gurus()
    {
        // Parameter: ModelTujuan, NamaTabelPivot, FK_ModelIni, FK_ModelTujuan
        return $this->belongsToMany(Guru::class, 'guru_mata_pelajaran', 'mata_pelajaran_id', 'guru_id')
                    ->withTimestamps();
    }

    /**
     * Relationship: Mata Pelajaran dimiliki oleh Jurusan (Opsional)
     * Jika null, berarti mapel umum
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    /**
     * Relationship: Mata Pelajaran memiliki banyak Jadwal Ujian
     */
    public function jadwalUjians()
    {
        return $this->hasMany(JadwalUjian::class);
    }

    // --- Helper Methods (Tetap pertahankan, sudah bagus) ---

    /**
     * Get durasi dalam format jam:menit
     */
    public function getDurasiFormatAttribute()
    {
        $hours = floor($this->durasi_ujian / 60);
        $minutes = $this->durasi_ujian % 60;
        
        if ($hours > 0) {
            return "{$hours} jam {$minutes} menit";
        }
        return "{$minutes} menit";
    }

    public function scopeUmum($query)
    {
        return $query->whereNull('jurusan_id');
    }

    public function scopeByJurusan($query, $jurusanId)
    {
        return $query->where('jurusan_id', $jurusanId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('nama_mapel', 'like', "%{$search}%")
                     ->orWhere('kode_mapel', 'like', "%{$search}%");
    }
}