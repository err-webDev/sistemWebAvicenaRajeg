<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nis',
        'nama_lengkap',
        'kelas_id',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'no_telepon', 
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relationship: Siswa dimiliki oleh Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Get jurusan siswa melalui kelas
     */
    public function getJurusanAttribute()
    {
        return $this->kelas->jurusan ?? null;
    }

    /**
     * Get nama jurusan
     */
    public function getNamaJurusanAttribute()
    {
        return $this->kelas->jurusan->nama_jurusan ?? '-';
    }

    /**
     * Get jadwal ujian siswa
     */
    public function jadwalUjians()
    {
        return $this->kelas->jadwalUjians();
    }

    /**
     * Get jadwal ujian hari ini
     */
    public function getJadwalHariIniAttribute()
    {
        return $this->kelas->jadwalUjians()
                    ->whereDate('tanggal_ujian', today())
                    ->with(['mataPelajaran', 'guru', 'ruangans'])
                    ->get();
    }

    /**
     * Get jadwal ujian minggu ini
     */
    public function jadwalMingguIni()
    {
        return $this->kelas->jadwalUjians()
                    ->whereBetween('tanggal_ujian', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ])
                    ->with(['mataPelajaran', 'guru'])
                    ->orderBy('tanggal_ujian')
                    ->orderBy('jam_mulai')
                    ->get();
    }

    /**
     * Get ruangan untuk ujian tertentu
     */
    public function getRuanganUjian($jadwalUjianId)
    {
        $jadwal = JadwalUjian::with('ruangans')->find($jadwalUjianId);
        
        if (!$jadwal) {
            return null;
        }

        // Logic untuk menentukan ruangan siswa berdasarkan nomor urut
        $siswaDiKelas = $this->kelas->siswas()
                            ->orderBy('nama_lengkap')
                            ->pluck('id')
                            ->toArray();
        
        $nomorUrut = array_search($this->id, $siswaDiKelas);
        
        $pembagianRuangans = $jadwal->pembagianRuangans()
                                    ->with('ruangan')
                                    ->orderBy('id')
                                    ->get();
        
        $totalAssigned = 0;
        foreach ($pembagianRuangans as $pembagian) {
            $totalAssigned += $pembagian->jumlah_siswa;
            if ($nomorUrut < $totalAssigned) {
                return $pembagian->ruangan;
            }
        }
        
        return null;
    }

    /**
     * Scope untuk siswa laki-laki
     */
    public function scopeLakiLaki($query)
    {
        return $query->where('jenis_kelamin', 'L');
    }

    /**
     * Scope untuk siswa perempuan
     */
    public function scopePerempuan($query)
    {
        return $query->where('jenis_kelamin', 'P');
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
    }

    /**
     * Scope by kelas
     */
    public function scopeByKelas($query, $kelasId)
    {
        return $query->where('kelas_id', $kelasId);
    }

    /**
     * Scope by jurusan
     */
    public function scopeByJurusan($query, $jurusanId)
    {
        return $query->whereHas('kelas', function($q) use ($jurusanId) {
            $q->where('jurusan_id', $jurusanId);
        });
    }
}