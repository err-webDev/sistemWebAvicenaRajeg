<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JadwalUjian extends Model
{
    use HasFactory;

    protected $table = 'jadwal_ujians';

    protected $fillable = [
        'mata_pelajaran_id',
        'kelas_id',
        'guru_id',
        'tanggal_ujian',
        'jam_mulai',
        'jam_selesai',
        'jenis_ujian'
    ];

    protected $casts = [
        'tanggal_ujian' => 'date'
    ];

    /**
     * Relationship: Jadwal Ujian dimiliki oleh Mata Pelajaran
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    /**
     * Relationship: Jadwal Ujian dimiliki oleh Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relationship: Jadwal Ujian diawasi oleh Guru
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    /**
     * Relationship: Jadwal Ujian memiliki banyak Pembagian Ruangan
     */
    public function pembagianRuangans()
    {
        return $this->hasMany(PembagianRuangan::class);
    }

    /**
     * Get ruangan untuk jadwal ini
     */
    public function ruangans()
    {
        return $this->hasManyThrough(
            Ruangan::class,
            PembagianRuangan::class,
            'jadwal_ujian_id',
            'id',
            'id',
            'ruangan_id'
        );
    }

    /**
     * Get formatted tanggal
     */
    public function getTanggalFormatAttribute()
    {
        return Carbon::parse($this->tanggal_ujian)->isoFormat('dddd, D MMMM YYYY');
    }

    /**
     * Get formatted waktu
     */
    public function getWaktuFormatAttribute()
    {
        return Carbon::parse($this->jam_mulai)->format('H:i') . ' - ' . 
               Carbon::parse($this->jam_selesai)->format('H:i');
    }

    /**
     * Get durasi ujian dalam menit
     */
    public function getDurasiAttribute()
    {
        $mulai = Carbon::parse($this->jam_mulai);
        $selesai = Carbon::parse($this->jam_selesai);
        return $mulai->diffInMinutes($selesai);
    }

    /**
     * Check apakah ujian sudah selesai
     */
    public function getIsSelesaiAttribute()
    {
        $sekarang = now();
        $tanggalSelesai = Carbon::parse($this->tanggal_ujian . ' ' . $this->jam_selesai);
        return $sekarang->greaterThan($tanggalSelesai);
    }

    /**
     * Check apakah ujian sedang berlangsung
     */
    public function getIsBerlangsungAttribute()
    {
        $sekarang = now();
        $tanggalMulai = Carbon::parse($this->tanggal_ujian . ' ' . $this->jam_mulai);
        $tanggalSelesai = Carbon::parse($this->tanggal_ujian . ' ' . $this->jam_selesai);
        
        return $sekarang->between($tanggalMulai, $tanggalSelesai);
    }

    /**
     * Check apakah ujian akan datang
     */
    public function getIsAkanDatangAttribute()
    {
        $sekarang = now();
        $tanggalMulai = Carbon::parse($this->tanggal_ujian . ' ' . $this->jam_mulai);
        return $sekarang->lessThan($tanggalMulai);
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->is_selesai) {
            return 'bg-gray-500';
        } elseif ($this->is_berlangsung) {
            return 'bg-green-500';
        } else {
            return 'bg-blue-500';
        }
    }

    /**
     * Get status text
     */
    public function getStatusTextAttribute()
    {
        if ($this->is_selesai) {
            return 'Selesai';
        } elseif ($this->is_berlangsung) {
            return 'Berlangsung';
        } else {
            return 'Akan Datang';
        }
    }

    /**
     * Get total siswa yang mengikuti ujian
     */
    public function getTotalSiswaAttribute()
    {
        return $this->kelas->siswas()->count();
    }

    /**
     * Scope untuk ujian hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal_ujian', today());
    }

    /**
     * Scope untuk ujian minggu ini
     */
    public function scopeMingguIni($query)
    {
        return $query->whereBetween('tanggal_ujian', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    /**
     * Scope untuk ujian bulan ini
     */
    public function scopeBulanIni($query)
    {
        return $query->whereMonth('tanggal_ujian', now()->month)
                    ->whereYear('tanggal_ujian', now()->year);
    }

    /**
     * Scope untuk ujian by jenis
     */
    public function scopeByJenis($query, $jenis)
    {
        return $query->where('jenis_ujian', $jenis);
    }

    /**
     * Scope untuk ujian yang akan datang
     */
    public function scopeAkanDatang($query)
    {
        return $query->where('tanggal_ujian', '>=', today())
                    ->orderBy('tanggal_ujian')
                    ->orderBy('jam_mulai');
    }

    /**
     * Scope untuk ujian yang sudah selesai
     */
    public function scopeSelesai($query)
    {
        return $query->where('tanggal_ujian', '<', today())
                    ->orWhere(function($q) {
                        $q->where('tanggal_ujian', today())
                          ->where('jam_selesai', '<', now()->format('H:i:s'));
                    });
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->whereHas('mataPelajaran', function($q) use ($search) {
                        $q->where('nama_mapel', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kelas', function($q) use ($search) {
                        $q->where('nama_kelas', 'like', "%{$search}%");
                    })
                    ->orWhereHas('guru', function($q) use ($search) {
                        $q->where('nama_lengkap', 'like', "%{$search}%");
                    });
    }
}