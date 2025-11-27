<?php

namespace App\Services;

use App\Models\JadwalUjian;
use App\Models\PembagianRuangan;
use App\Models\Ruangan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class JadwalGeneratorService
{
    /**
     * Generate jadwal ujian otomatis
     */
    public function generate($request)
    {
        try {
            DB::beginTransaction();

            $tanggalMulai = Carbon::parse($request->tanggal_mulai);
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai);
            $jenisUjian = $request->jenis_ujian;
            $kelasIds = $request->kelas_ids ?? [];

            // Ambil data yang dibutuhkan
            $mataPelajarans = MataPelajaran::all();
            $kelases = Kelas::whereIn('id', $kelasIds)->with('siswas')->get();
            $ruangans = Ruangan::where('status', 'tersedia')->orderBy('kapasitas', 'desc')->get();

            $currentDate = $tanggalMulai->copy();
            $jamSlots = ['08:00:00', '10:30:00', '13:00:00', '15:30:00'];
            $generatedCount = 0;

            foreach ($kelases as $kelas) {
                foreach ($mataPelajarans as $mapel) {
                    // Reset ke awal jika sudah lewat dari tanggal selesai
                    if ($currentDate->greaterThan($tanggalSelesai)) {
                        break 2; // Keluar dari kedua loop
                    }

                    // Skip weekend
                    while ($currentDate->isWeekend()) {
                        $currentDate->addDay();
                    }

                    // Cari slot waktu yang tersedia
                    $slotTersedia = null;
                    foreach ($jamSlots as $slot) {
                        $jamSelesai = Carbon::parse($slot)->addMinutes($mapel->durasi_ujian)->format('H:i:s');
                        
                        if (!$this->cekKonflik($kelas->id, $currentDate, $slot, $jamSelesai)) {
                            $slotTersedia = $slot;
                            break;
                        }
                    }

                    // Jika tidak ada slot tersedia, pindah ke hari berikutnya
                    if (!$slotTersedia) {
                        $currentDate->addDay();
                        while ($currentDate->isWeekend()) {
                            $currentDate->addDay();
                        }
                        $slotTersedia = $jamSlots[0];
                    }

                    $jamSelesai = Carbon::parse($slotTersedia)->addMinutes($mapel->durasi_ujian)->format('H:i:s');

                    // Pilih guru yang available
                    $guru = $this->assignGuru($currentDate, $slotTersedia, $jamSelesai);

                    // Buat jadwal ujian
                    $jadwal = JadwalUjian::create([
                        'mata_pelajaran_id' => $mapel->id,
                        'kelas_id' => $kelas->id,
                        'guru_id' => $guru->id,
                        'tanggal_ujian' => $currentDate,
                        'jam_mulai' => $slotTersedia,
                        'jam_selesai' => $jamSelesai,
                        'jenis_ujian' => $jenisUjian
                    ]);

                    // Assign ruangan
                    $this->assignRuangan($jadwal, $kelas, $ruangans, $currentDate, $slotTersedia, $jamSelesai);

                    $generatedCount++;

                    // Pindah ke slot berikutnya untuk mapel selanjutnya
                    $currentSlotIndex = array_search($slotTersedia, $jamSlots);
                    if ($currentSlotIndex !== false && $currentSlotIndex < count($jamSlots) - 1) {
                        // Masih ada slot di hari yang sama, tidak perlu ganti hari
                    } else {
                        // Sudah slot terakhir, pindah ke hari berikutnya
                        $currentDate->addDay();
                        while ($currentDate->isWeekend()) {
                            $currentDate->addDay();
                        }
                    }
                }
            }

            DB::commit();

            return [
                'success' => true,
                'message' => "Berhasil generate {$generatedCount} jadwal ujian",
                'total' => $generatedCount
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal generate jadwal: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cek apakah ada konflik jadwal
     */
    private function cekKonflik($kelasId, $tanggal, $jamMulai, $jamSelesai)
    {
        return JadwalUjian::where('kelas_id', $kelasId)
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
     * Assign guru pengawas yang available
     */
    private function assignGuru($tanggal, $jamMulai, $jamSelesai)
    {
        // Cari guru yang tidak ada jadwal di waktu tersebut
        $guruAvailable = Guru::whereDoesntHave('jadwalUjians', function($query) use ($tanggal, $jamMulai, $jamSelesai) {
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
        ->withCount(['jadwalUjians' => function($query) use ($tanggal) {
            $query->whereMonth('tanggal_ujian', $tanggal->month)
                  ->whereYear('tanggal_ujian', $tanggal->year);
        }])
        ->orderBy('jadwal_ujians_count', 'asc')
        ->first();

        // Jika tidak ada guru available, ambil random
        if (!$guruAvailable) {
            $guruAvailable = Guru::inRandomOrder()->first();
        }

        return $guruAvailable;
    }

    /**
     * Assign ruangan untuk jadwal ujian
     */
    private function assignRuangan($jadwal, $kelas, $ruangans, $tanggal, $jamMulai, $jamSelesai)
    {
        $jumlahSiswa = $kelas->siswas->count();
        $remaining = $jumlahSiswa;

        // Cari ruangan yang available di waktu tersebut
        $ruanganAvailable = $ruangans->filter(function($ruangan) use ($tanggal, $jamMulai, $jamSelesai) {
            return !PembagianRuangan::whereHas('jadwalUjian', function($query) use ($ruangan, $tanggal, $jamMulai, $jamSelesai) {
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
            ->where('ruangan_id', $ruangan->id)
            ->exists();
        });

        foreach ($ruanganAvailable as $ruangan) {
            if ($remaining <= 0) break;

            $kapasitas = min($ruangan->kapasitas, $remaining);

            PembagianRuangan::create([
                'jadwal_ujian_id' => $jadwal->id,
                'ruangan_id' => $ruangan->id,
                'jumlah_siswa' => $kapasitas
            ]);

            $remaining -= $kapasitas;
        }

        // Jika masih ada sisa siswa (tidak cukup ruangan)
        if ($remaining > 0) {
            \Log::warning("Tidak cukup ruangan untuk jadwal ID {$jadwal->id}. Sisa {$remaining} siswa belum teralokasi.");
        }
    }

    /**
     * Delete all jadwal for regenerate
     */
    public function deleteAll($jenisUjian = null)
    {
        try {
            DB::beginTransaction();

            $query = JadwalUjian::query();
            
            if ($jenisUjian) {
                $query->where('jenis_ujian', $jenisUjian);
            }

            $count = $query->count();
            $query->delete();

            DB::commit();

            return [
                'success' => true,
                'message' => "Berhasil menghapus {$count} jadwal ujian"
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal menghapus jadwal: ' . $e->getMessage()
            ];
        }
    }
}