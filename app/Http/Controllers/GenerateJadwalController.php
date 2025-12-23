<?php

namespace App\Http\Controllers;

use App\Models\JadwalUjian;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GenerateJadwalController extends Controller
{
    public function index()
    {
        $mataPelajarans = MataPelajaran::all();
        $kelas = Kelas::all();
        $ruangans = Ruangan::where('status', 'Tersedia')->get();
        
        return view('generate_jadwal.index', compact('mataPelajarans', 'kelas', 'ruangans'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required', 
            'jenis_ujian' => 'required|in:UTS,UAS',
            'kelas_ids' => 'required|array',
            'mata_pelajaran_ids' => 'required|array',
        ]);

        // 1. DATA MASTER (Diacak supaya mapel awal tiap kelas beda-beda)
        $allMapels = MataPelajaran::with('gurus')
                        ->whereIn('id', $validated['mata_pelajaran_ids'])
                        ->inRandomOrder() // PENTING: Acak urutan agar tidak semua kelas minta Penjas duluan
                        ->get();
        
        $kelasIds = $validated['kelas_ids'];
        $ruangans = Ruangan::where('status', 'Tersedia')->get();

        if ($ruangans->count() < count($kelasIds)) {
            return back()->withErrors(['error' => 'Jumlah ruangan kurang.']);
        }

        // Mapping Ruangan Tetap
        $mapKelasRuangan = [];
        foreach ($kelasIds as $index => $kId) {
            if (isset($ruangans[$index])) {
                $mapKelasRuangan[$kId] = $ruangans[$index];
            }
        }

        $jamMulaiInput = $validated['jam_mulai']; 
        $jadwalGenerated = 0;

        // --- MULAI LOGIKA PER KELAS ---
        foreach ($kelasIds as $kelasId) {
            
            // Siapkan daftar mapel yang harus diuji kelas ini
            $pendingMapels = $allMapels->pluck('id')->toArray(); 
            
            $currDate = Carbon::parse($validated['tanggal_mulai']);
            $ruanganTetap = $mapKelasRuangan[$kelasId];

            // Loop Hari
            while (count($pendingMapels) > 0) {
                
                // Cek Batas Tanggal
                if ($currDate->gt(Carbon::parse($validated['tanggal_selesai']))) {
                    break; 
                }

                // Skip Libur
                if ($currDate->isWeekend()) {
                    $currDate->addDay();
                    continue;
                }

                // Reset Jam Mulai
                $currTime = Carbon::parse($jamMulaiInput);
                
                // Konfigurasi Hari
                if ($currDate->isFriday()) {
                    $maxMapel = 2; 
                    $jamPulang = '11:30'; 
                } else {
                    $maxMapel = 3; 
                    $jamPulang = '15:00'; 
                }

                $mapelCountToday = 0;

                // Loop Slot Waktu Harian
                while ($mapelCountToday < $maxMapel && count($pendingMapels) > 0) {

                    // Cek Jam Istirahat (10:00 - 10:30)
                    if ($currTime->format('H:i') >= '10:00' && $currTime->format('H:i') < '10:30') {
                        $currTime = Carbon::parse('10:30'); 
                    }

                    // Cek Jam Pulang
                    if ($currTime->format('H:i') >= $jamPulang) {
                        break; 
                    }

                    // --- CARI MAPEL YANG GURUNYA KOSONG ---
                    $selectedMapel = null;
                    $selectedGuru = null;
                    $keyToRemove = null;

                    foreach ($pendingMapels as $key => $mapelId) {
                        $mapelObj = $allMapels->find($mapelId);
                        $durasi = $mapelObj->durasi_ujian ?? 90;
                        
                        // Hitung waktu selesai calon ujian ini
                        $startTest = $currTime->format('H:i');
                        $endTest = $currTime->copy()->addMinutes($durasi)->format('H:i');
                        
                        // Cek Ketersediaan Guru
                        foreach ($mapelObj->gurus as $guru) {
                            
                            // LOGIC BENTROK DIPERBAIKI (OVERLAP CHECK)
                            // Logika: Bentrok jika (StartA < EndB) DAN (EndA > StartB)
                            $guruBentrok = JadwalUjian::where('tanggal_ujian', $currDate->format('Y-m-d'))
                                ->where('guru_id', $guru->id)
                                ->where(function($q) use ($startTest, $endTest) {
                                    $q->where('jam_mulai', '<', $endTest)
                                      ->where('jam_selesai', '>', $startTest);
                                })->exists();
                            
                            if (!$guruBentrok) {
                                $selectedMapel = $mapelObj;
                                $selectedGuru = $guru;
                                $keyToRemove = $key;
                                break 2; // Ketemu!
                            }
                        }
                    }

                    // --- EKSEKUSI ---
                    if ($selectedMapel && $selectedGuru) {
                        $durasi = $selectedMapel->durasi_ujian ?? 90;
                        $jamSelesai = $currTime->copy()->addMinutes($durasi);

                        JadwalUjian::create([
                            'mata_pelajaran_id' => $selectedMapel->id,
                            'kelas_id' => $kelasId,
                            'ruangan_id' => $ruanganTetap->id,
                            'guru_id' => $selectedGuru->id,
                            'tanggal_ujian' => $currDate->format('Y-m-d'),
                            'jam_mulai' => $currTime->format('H:i'),
                            'jam_selesai' => $jamSelesai->format('H:i'),
                            'jenis_ujian' => $validated['jenis_ujian'],
                            'keterangan' => 'Auto Generated',
                        ]);

                        $jadwalGenerated++;
                        unset($pendingMapels[$keyToRemove]);
                        
                        $currTime = $jamSelesai;
                        $mapelCountToday++;

                    } else {
                        // Jika semua guru sibuk, geser 30 menit
                        $currTime->addMinutes(30); 
                    }
                }
                
                $currDate->addDay();
            }
        }

        if ($jadwalGenerated == 0) {
            return back()->withErrors(['error' => 'Gagal generate.']);
        }

        return redirect()->route('jadwal-ujian.index')->with('success', 'Berhasil generate ' . $jadwalGenerated . ' jadwal. Periksa overlap aman.');
    }
}