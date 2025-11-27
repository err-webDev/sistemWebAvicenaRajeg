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
        'guru_id',


    ];

    protected $casts = [
        'durasi_ujian' => 'integer'
    ];

    /**
     * Relationship: Mata Pelajaran dimiliki oleh Jurusan
     */
    
    public function gurus()
    {
        return $this->hasMany(Guru::class);
    }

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

    /**
     * Scope untuk mata pelajaran umum (tanpa jurusan spesifik)
     */
    public function scopeUmum($query)
    {
        return $query->whereNull('jurusan_id');
    }

    /**
     * Scope untuk mata pelajaran jurusan tertentu
     */
    public function scopeByJurusan($query, $jurusanId)
    {
        return $query->where('jurusan_id', $jurusanId);
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('nama_mapel', 'like', "%{$search}%")
                    ->orWhere('kode_mapel', 'like', "%{$search}%");
    }
}