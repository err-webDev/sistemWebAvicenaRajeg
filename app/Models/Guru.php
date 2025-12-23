<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MataPelajaran;
use App\Models\JadwalUjian;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'gurus';

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'mata_pelajaran_id',
        'email',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'no_telepon'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relationship: Guru mengawasi banyak Jadwal Ujian
     */

    public function mataPelajarans()
    {
        return $this->belongsToMany(MataPelajaran::class);
    }

    public function jadwalUjians()
    {
        return $this->hasMany(JadwalUjian::class);
    }

    /**
     * Get total jadwal ujian yang diawasi
     */
    public function getTotalJadwalAttribute()
    {
        return $this->jadwalUjians()->count();
    }

    /**
     * Get jadwal ujian hari ini
     */
    public function getJadwalHariIniAttribute()
    {
        return $this->jadwalUjians()
                    ->whereDate('tanggal_ujian', today())
                    ->with(['mataPelajaran', 'kelas', 'ruangan'])
                    ->get();
    }

    /**
     * Get jadwal ujian minggu ini
     */
    public function jadwalMingguIni()
    {
        return $this->jadwalUjians()
                    ->whereBetween('tanggal_ujian', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ])
                    ->with(['mataPelajaran', 'kelas'])
                    ->orderBy('tanggal_ujian')
                    ->orderBy('jam_mulai')
                    ->get();
    }

    /**
     * Check apakah guru available di waktu tertentu
     */
    public function isAvailable($tanggal, $jamMulai, $jamSelesai)
    {
        return !$this->jadwalUjians()
                    ->where('tanggal_ujian', $tanggal)
                    ->where(function($query) use ($jamMulai, $jamSelesai) {
                        $query->whereBetween('jam_mulai', [$jamMulai, $jamSelesai])
                                ->orWhereBetween('jam_selesai', [$jamMulai, $jamSelesai])
                                ->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                                    $q->where('jam_mulai', '<=', $jamMulai)
                                    ->where('jam_selesai', '>=', $jamSelesai);
                                });
                    })
                    ->exists();
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
    }

    /**
     * Scope untuk guru yang available
     */
    public function scopeAvailableAt($query, $tanggal, $jamMulai, $jamSelesai)
    {
        return $query->whereDoesntHave('jadwalUjians', function($q) use ($tanggal, $jamMulai, $jamSelesai) {
            $q->where('tanggal_ujian', $tanggal)
              ->where(function($query) use ($jamMulai, $jamSelesai) {
                  $query->whereBetween('jam_mulai', [$jamMulai, $jamSelesai])
                        ->orWhereBetween('jam_selesai', [$jamMulai, $jamSelesai])
                        ->orWhere(function($q) use ($jamMulai, $jamSelesai) {
                            $q->where('jam_mulai', '<=', $jamMulai)
                              ->where('jam_selesai', '>=', $jamSelesai);
                        });
              });
        });
    }
}