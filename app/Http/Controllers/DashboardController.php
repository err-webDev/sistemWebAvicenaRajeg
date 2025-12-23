<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\JadwalUjian;
use App\Models\Ruangan;
use App\Models\MataPelajaran;
use Carbon\Carbon; 

class DashboardController extends Controller
{
    public function index()
    {
        
        $data = [
            'total_guru' => Guru::count(),
            'total_kelas' => Kelas::count(),
            'total_ruangan' => Ruangan::count(),
            'total_mapel' => MataPelajaran::count(),
            'jadwal_hari_ini' => JadwalUjian::whereDate('tanggal_ujian', Carbon::today())->count(),
            'jadwal_mendatang' => JadwalUjian::whereDate('tanggal_ujian', '>', Carbon::today())->count(),
        ];

        
        $jadwal_terbaru = JadwalUjian::with(['mataPelajaran', 'kelas', 'ruangan', 'guru'])
                            ->whereDate('tanggal_ujian', '>=', Carbon::today())
                            ->orderBy('tanggal_ujian', 'asc') 
                            ->orderBy('jam_mulai', 'asc')     
                            ->limit(5)                        
                            ->get();

        
        return view('dashboard.index', compact('data', 'jadwal_terbaru'));
    }
}