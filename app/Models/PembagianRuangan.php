<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembagianRuangan extends Model
{
    use HasFactory;

    protected $table = 'pembagian_ruangans';

    protected $fillable = [
        'jadwal_ujian_id',
        'ruangan_id',
        'jumlah_siswa'
    ];

    protected $casts = [
        'jumlah_siswa' => 'integer'
    ];

    /**
     * Relationship: Pembagian Ruangan dimiliki oleh Jadwal Ujian
     */
    public function jadwalUjian()
    {
        return $this->belongsTo(JadwalUjian::class);
    }

    /**
     * Relationship: Pembagian Ruangan dimiliki oleh Ruangan
     */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    /**
     * Get persentase pengisian ruangan
     */
    public function getPersentasePengisianAttribute()
    {
        if ($this->ruangan->kapasitas == 0) {
            return 0;
        }
        return round(($this->jumlah_siswa / $this->ruangan->kapasitas) * 100, 2);
    }

    /**
     * Check apakah ruangan penuh
     */
    public function getIsPenuhAttribute()
    {
        return $this->jumlah_siswa >= $this->ruangan->kapasitas;
    }

    /**
     * Get sisa kapasitas
     */
    public function getSisaKapasitasAttribute()
    {
        return max(0, $this->ruangan->kapasitas - $this->jumlah_siswa);
    }

    /**
     * Scope untuk ruangan yang penuh
     */
    public function scopePenuh($query)
    {
        return $query->whereRaw('jumlah_siswa >= (SELECT kapasitas FROM ruangans WHERE ruangans.id = pembagian_ruangans.ruangan_id)');
    }

    /**
     * Scope untuk ruangan yang masih ada sisa
     */
    public function scopeTersedia($query)
    {
        return $query->whereRaw('jumlah_siswa < (SELECT kapasitas FROM ruangans WHERE ruangans.id = pembagian_ruangans.ruangan_id)');
    }
}