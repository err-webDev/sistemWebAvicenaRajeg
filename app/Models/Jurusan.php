<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusans';

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi'
    ];

    /**
     * Relationship: Jurusan memiliki banyak Kelas
     */
    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    /**
     * Relationship: Jurusan memiliki banyak Mata Pelajaran
     */
    public function mataPelajarans()
    {
        return $this->hasMany(MataPelajaran::class);
    }

    /**
     * Get total siswa di jurusan ini
     */
    public function getTotalSiswaAttribute()
    {
        return $this->kelas()->withCount('siswas')->get()->sum('siswas_count');
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('nama_jurusan', 'like', "%{$search}%")
                    ->orWhere('kode_jurusan', 'like', "%{$search}%");
    }
}