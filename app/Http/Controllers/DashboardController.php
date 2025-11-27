<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\JadwalUjian;
use App\Models\Ruangan;
use App\Models\MataPelajaran;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_siswa' => Siswa::count(),
            'total_guru' => Guru::count(),
            'total_kelas' => Kelas::count(),
            'total_ruangan' => Ruangan::count(),
            'total_mapel' => MataPelajaran::count(),
            'jadwal_hari_ini' => JadwalUjian::whereDate('tanggal_ujian', today())->count(),
            'jadwal_mendatang' => JadwalUjian::where('tanggal_ujian', '>', today())->count(),
        ];

        return view('dashboard.index', compact('data'));
    }
}