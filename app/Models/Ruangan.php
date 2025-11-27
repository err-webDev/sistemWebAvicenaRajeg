<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangans';

    protected $fillable = [
        'kode_ruangan',
        'nama_ruangan',
        'kapasitas',
        'lokasi',
        'status'
    ];

    protected $casts = [
        'kapasitas' => 'integer'
    ];

    /**
     * Relationship: Ruangan memiliki banyak Pembagian Ruangan
     */
    public function pembagianRuangans()
    {
        return $this->hasMany(PembagianRuangan::class);
    }

    /**
     * Get jadwal ujian di ruangan ini
     */
    public function jadwalUjians()
    {
        return $this->hasManyThrough(
            JadwalUjian::class,
            PembagianRuangan::class,
            'ruangan_id',
            'id',
            'id',
            'jadwal_ujian_id'
        );
    }

    /**
     * Check apakah ruangan tersedia di waktu tertentu
     */
    public function isAvailable($tanggal, $jamMulai, $jamSelesai)
    {
        if ($this->status !== 'tersedia') {
            return false;
        }

        return !$this->pembagianRuangans()
                    ->whereHas('jadwalUjian', function($query) use ($tanggal, $jamMulai, $jamSelesai) {
                        $query->where('tanggal_ujian', $tanggal)
                              ->where(function($q) use ($jamMulai, $jamSelesai) {
                                  $q->whereBetween('jam_mulai', [$jamMulai, $jamSelesai])
                                    ->orWhereBetween('jam_selesai', [$jamMulai, $jamSelesai])
                                    ->orWhere(function($query) use ($jamMulai, $jamSelesai) {
                                        $query->where('jam_mulai', '<=', $jamMulai)
                                              ->where('jam_selesai', '>=', $jamSelesai);
                                    });
                              });
                    })
                    ->exists();
    }

    /**
     * Get jadwal ujian hari ini
     */
    public function getJadwalHariIniAttribute()
    {
        return $this->pembagianRuangans()
                    ->whereHas('jadwalUjian', function($query) {
                        $query->whereDate('tanggal_ujian', today());
                    })
                    ->with(['jadwalUjian.mataPelajaran', 'jadwalUjian.kelas', 'jadwalUjian.guru'])
                    ->get();
    }

    /**
     * Get jadwal ujian minggu ini
     */
    public function jadwalMingguIni()
    {
        return $this->pembagianRuangans()
                    ->whereHas('jadwalUjian', function($query) {
                        $query->whereBetween('tanggal_ujian', [
                            now()->startOfWeek(),
                            now()->endOfWeek()
                        ]);
                    })
                    ->with(['jadwalUjian.mataPelajaran', 'jadwalUjian.kelas'])
                    ->get();
    }

    /**
     * Get persentase penggunaan ruangan
     */
    public function getPersentasePenggunaanAttribute()
    {
        $totalJadwal = $this->pembagianRuangans()->count();
        $totalHariKerja = 20; // Rata-rata hari kerja per bulan
        $totalSlotPerHari = 4; // 4 slot ujian per hari
        $totalSlot = $totalHariKerja * $totalSlotPerHari;
        
        return $totalSlot > 0 ? round(($totalJadwal / $totalSlot) * 100, 2) : 0;
    }

    /**
     * Scope untuk ruangan tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    /**
     * Scope untuk ruangan tidak tersedia
     */
    public function scopeTidakTersedia($query)
    {
        return $query->where('status', 'tidak_tersedia');
    }

    /**
     * Scope untuk ruangan available di waktu tertentu
     */
    public function scopeAvailableAt($query, $tanggal, $jamMulai, $jamSelesai)
    {
        return $query->where('status', 'tersedia')
                    ->whereDoesntHave('pembagianRuangans', function($q) use ($tanggal, $jamMulai, $jamSelesai) {
                        $q->whereHas('jadwalUjian', function($query) use ($tanggal, $jamMulai, $jamSelesai) {
                            $query->where('tanggal_ujian', $tanggal)
                                  ->where(function($q) use ($jamMulai, $jamSelesai) {
                                      $q->whereBetween('jam_mulai', [$jamMulai, $jamSelesai])
                                        ->orWhereBetween('jam_selesai', [$jamMulai, $jamSelesai])
                                        ->orWhere(function($query) use ($jamMulai, $jamSelesai) {
                                            $query->where('jam_mulai', '<=', $jamMulai)
                                                  ->where('jam_selesai', '>=', $jamSelesai);
                                        });
                                  });
                        });
                    });
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('nama_ruangan', 'like', "%{$search}%")
                    ->orWhere('kode_ruangan', 'like', "%{$search}%");
    }
}