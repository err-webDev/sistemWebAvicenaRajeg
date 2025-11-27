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
            'kelas_ids.*' => 'exists:kelas,id',
            'mata_pelajaran_ids' => 'required|array',
            'mata_pelajaran_ids.*' => 'exists:mata_pelajarans,id',
        ]);

        $tanggalMulai = Carbon::parse($validated['tanggal_mulai']);
        $tanggalSelesai = Carbon::parse($validated['tanggal_selesai']);
        $jamMulai = $validated['jam_mulai'];
        $jenisUjian = $validated['jenis_ujian'];
        
        // Load relasi gurus untuk setiap mata pelajaran
        $mataPelajarans = MataPelajaran::with('gurus')->whereIn('id', $validated['mata_pelajaran_ids'])->get();
        $kelasIds = $validated['kelas_ids'];
        $ruangans = Ruangan::where('status', 'Tersedia')->get();

        if ($ruangans->isEmpty()) {
            return back()->withErrors(['error' => 'Tidak ada ruangan yang tersedia.']);
        }

        $jadwalGenerated = [];
        $currentDate = $tanggalMulai->copy();
        $kelasIndex = 0;

        foreach ($mataPelajarans as $mapel) {
            // Ambil guru pertama dari mata pelajaran
            $guru = $mapel->gurus->first();
            
            // Lewati mata pelajaran yang belum punya guru
            if (!$guru) {
                continue;
            }

            foreach ($kelasIds as $kelasId) {
                // Lewati akhir pekan (Minggu = 0, Sabtu = 6)
                while ($currentDate->dayOfWeek == 0 || $currentDate->dayOfWeek == 6) {
                    $currentDate->addDay();
                }

                if ($currentDate->greaterThan($tanggalSelesai)) {
                    break 2; // Hentikan semua loop
                }

                $ruangan = $ruangans[$kelasIndex % $ruangans->count()];
                $jamSelesai = Carbon::parse($jamMulai)->addMinutes($mapel->durasi_ujian)->format('H:i');

                // Cek bentrok jadwal
                $bentrok = JadwalUjian::where('tanggal_ujian', $currentDate->format('Y-m-d'))
                    ->where('ruangan_id', $ruangan->id)
                    ->where(function($q) use ($jamMulai, $jamSelesai) {
                        $q->whereBetween('jam_mulai', [$jamMulai, $jamSelesai])
                          ->orWhereBetween('jam_selesai', [$jamMulai, $jamSelesai])
                          ->orWhere(function($q2) use ($jamMulai, $jamSelesai) {
                              $q2->where('jam_mulai', '<=', $jamMulai)
                                 ->where('jam_selesai', '>=', $jamSelesai);
                          });
                    })->exists();

                if (!$bentrok) {
                    // Sertakan guru_id saat membuat jadwal
                    $jadwal = JadwalUjian::create([
                        'mata_pelajaran_id' => $mapel->id,
                        'kelas_id' => $kelasId,
                        'ruangan_id' => $ruangan->id,
                        'guru_id' => $guru->id, 
                        'tanggal_ujian' => $currentDate->format('Y-m-d'),
                        'jam_mulai' => $jamMulai,
                        'jam_selesai' => $jamSelesai,
                        'jenis_ujian' => $jenisUjian,
                        'keterangan' => 'Generated automatically',
                    ]);

                    $jadwalGenerated[] = $jadwal;
                }

                $kelasIndex++;
                
                // Pindah ke hari berikutnya setelah semua kelas untuk mapel ini dijadwalkan
                if ($kelasIndex % count($kelasIds) == 0) {
                    $currentDate->addDay();
                }
            }
        }

        if (empty($jadwalGenerated)) {
            return back()->withErrors([
                'error' => 'Tidak ada jadwal yang berhasil dibuat. Pastikan semua mata pelajaran yang dipilih sudah memiliki guru pengampu.'
            ]);
        }

        return redirect()->route('jadwal-ujian.index')
            ->with('success', 'Berhasil generate ' . count($jadwalGenerated) . ' jadwal ujian.');
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required',
            'jenis_ujian' => 'required|in:UTS,UAS',
            'kelas_ids' => 'required|array',
            'mata_pelajaran_ids' => 'required|array',
        ]);

        // Untuk preview, Anda bisa load data lengkap termasuk guru
        $mataPelajarans = MataPelajaran::with('gurus')->whereIn('id', $validated['mata_pelajaran_ids'])->get();
        $kelasList = Kelas::whereIn('id', $validated['kelas_ids'])->get();
        $ruangans = Ruangan::where('status', 'Tersedia')->get();

        // Simulasi jadwal tanpa menyimpan (opsional)
        // Di sini Anda bisa kirim data ke view untuk ditampilkan

        return view('generate_jadwal.preview', compact(
            'validated',
            'mataPelajarans',
            'kelasList',
            'ruangans'
        ));
    }
}