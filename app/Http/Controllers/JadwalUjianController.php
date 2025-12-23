<?php

namespace App\Http\Controllers;

use App\Models\JadwalUjian;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\Ruangan;
use App\Models\Guru;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalUjianController extends Controller
{
    public function index(Request $request)
    {
        // 1. Siapkan Query Dasar
        $query = JadwalUjian::with(['mataPelajaran', 'kelas', 'ruangan', 'guru']);

        // 2. Terapkan Filter (jika ada input dari form search/filter)
        if ($request->has('tanggal_ujian') && $request->tanggal_ujian != '') {
            $query->whereDate('tanggal_ujian', $request->tanggal_ujian);
        }

        if ($request->has('kelas_id') && $request->kelas_id != '') {
            $query->where('kelas_id', $request->kelas_id);
        }

        // 3. LOGIKA EXPORT / CETAK (Dari Tombol Dashboard)
        if ($request->has('export')) {
            $type = $request->get('export');
            
            // Ambil semua data (tanpa pagination) urut tanggal & jam
            $allData = $query->orderBy('tanggal_ujian')->orderBy('jam_mulai')->get();

            if ($type == 'guru') {
                // Grouping data berdasarkan ID Guru
                $groupedJadwal = $allData->groupBy('guru_id');
                
                return view('jadwal_ujian.jadwal-cetak-guru', compact('groupedJadwal', ));
            }

            if ($type == 'kelas') {
                // Grouping data berdasarkan ID Kelas
                $groupedJadwal = $allData->groupBy('kelas_id');
                // Ambil detail kelas untuk judul halaman
                $kelasData = Kelas::whereIn('id', $groupedJadwal->keys())->get()->keyBy('id');
                
                // Note: view menerima variabel 'kelas' sebagai detail kelas
                return view('jadwal_ujian.jadwal-cetak-kelas', [
                    'groupedJadwal' => $groupedJadwal, 
                    'kelas' => $kelasData
                ]);
            }
            
            if ($type == 'absensi') {
                // Gunakan template cetak biasa (list panjang) untuk absensi/berita acara
                return view('jadwal_ujian.jadwal-cetak', ['jadwals' => $allData]);
            }
        }

        // 4. Tampilan Web Biasa (Index List dengan Pagination)
        $jadwals = $query->orderBy('tanggal_ujian')->orderBy('jam_mulai')->paginate(15);
        $kelas = Kelas::all(); // Untuk dropdown filter di view index
        
        return view('jadwal_ujian.index', compact('jadwals', 'kelas'));
    }

    public function create()
    {
        $mataPelajarans = MataPelajaran::with('gurus')->get();
        $kelas = Kelas::all();
        $ruangans = Ruangan::where('status', 'Tersedia')->get();
        
        return view('jadwal_ujian.create', compact('mataPelajarans', 'kelas', 'ruangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'kelas_id' => 'required|exists:kelas,id',
            'ruangan_id' => 'required|exists:ruangans,id',
            'tanggal_ujian' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'jenis_ujian' => 'required|in:UTS,UAS',
            'keterangan' => 'nullable|string',
        ]);

        //  Ambil guru pertama dari mata pelajaran
        $mataPelajaran = MataPelajaran::with('gurus')->findOrFail($validated['mata_pelajaran_id']);
        $guruPertama = $mataPelajaran->gurus->first();

        if (!$guruPertama) {
            return back()->withInput()
                ->withErrors(['error' => 'Mata pelajaran "' . $mataPelajaran->nama_mapel . '" belum memiliki guru pengampu. Silakan tambahkan guru terlebih dahulu.']);
        }

        $validated['guru_id'] = $guruPertama->id;

        // Cek bentrok jadwal
        $bentrok = JadwalUjian::where('tanggal_ujian', $validated['tanggal_ujian'])
            ->where('ruangan_id', $validated['ruangan_id'])
            ->where(function($q) use ($validated) {
                $q->whereBetween('jam_mulai', [$validated['jam_mulai'], $validated['jam_selesai']])
                  ->orWhereBetween('jam_selesai', [$validated['jam_mulai'], $validated['jam_selesai']])
                  ->orWhere(function($q2) use ($validated) {
                      $q2->where('jam_mulai', '<=', $validated['jam_mulai'])
                           ->where('jam_selesai', '>=', $validated['jam_selesai']);
                  });
            })->exists();

        if ($bentrok) {
            return back()->withInput()
                ->withErrors(['error' => 'Jadwal bentrok! Ruangan sudah digunakan pada waktu tersebut.']);
        }

        JadwalUjian::create($validated);

        return redirect()->route('jadwal-ujian.index')
            ->with('success', 'Jadwal ujian berhasil ditambahkan.');
    }

    public function show(JadwalUjian $jadwalUjian)
    {
        $jadwalUjian->load(['mataPelajaran.gurus', 'kelas.jurusan', 'ruangan']);
        return view('jadwal_ujian.show', compact('jadwalUjian'));
    }

    public function edit(JadwalUjian $jadwalUjian)
    {
        $mataPelajarans = MataPelajaran::with('gurus')->get();
        $kelas = Kelas::all();
        $ruangans = Ruangan::where('status', 'Tersedia')->get();
        
        //  Ambil guru saat ini untuk tampilan (opsional)
        $currentGuru = $jadwalUjian->guru;
        
        return view('jadwal_ujian.edit', compact('jadwalUjian', 'mataPelajarans', 'kelas', 'ruangans'));
    }

    public function update(Request $request, JadwalUjian $jadwalUjian)
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'kelas_id' => 'required|exists:kelas,id',
            'ruangan_id' => 'required|exists:ruangans,id',
            'tanggal_ujian' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'jenis_ujian' => 'required|in:UTS,UAS',
            'keterangan' => 'nullable|string',
        ]);

        //  Update guru_id berdasarkan mata pelajaran baru
        $mataPelajaran = MataPelajaran::with('gurus')->findOrFail($validated['mata_pelajaran_id']);
        $guruPertama = $mataPelajaran->gurus->first();

        if (!$guruPertama) {
            return back()->withInput()
                ->withErrors(['error' => 'Mata pelajaran "' . $mataPelajaran->nama_mapel . '" belum memiliki guru pengampu.']);
        }

        $validated['guru_id'] = $guruPertama->id;

        // Cek bentrok jadwal (kecuali jadwal yang sedang diedit)
        $bentrok = JadwalUjian::where('id', '!=', $jadwalUjian->id)
            ->where('tanggal_ujian', $validated['tanggal_ujian'])
            ->where('ruangan_id', $validated['ruangan_id'])
            ->where(function($q) use ($validated) {
                $q->whereBetween('jam_mulai', [$validated['jam_mulai'], $validated['jam_selesai']])
                  ->orWhereBetween('jam_selesai', [$validated['jam_mulai'], $validated['jam_selesai']])
                  ->orWhere(function($q2) use ($validated) {
                      $q2->where('jam_mulai', '<=', $validated['jam_mulai'])
                           ->where('jam_selesai', '>=', $validated['jam_selesai']);
                  });
            })->exists();

        if ($bentrok) {
            return back()->withInput()
                ->withErrors(['error' => 'Jadwal bentrok! Ruangan sudah digunakan pada waktu tersebut.']);
        }

        $jadwalUjian->update($validated);

        return redirect()->route('jadwal-ujian.index')
            ->with('success', 'Jadwal ujian berhasil diperbarui.');
    }

    public function destroy(JadwalUjian $jadwalUjian)
    {
        $jadwalUjian->delete();

        return redirect()->route('jadwal-ujian.index')
            ->with('success', 'Jadwal ujian berhasil dihapus.');
    }

    // Method ini tetap ada jika Anda ingin tombol cetak manual biasa
    public function cetak()
    {
        $jadwals = JadwalUjian::with(['mataPelajaran', 'guru', 'kelas', 'ruangan'])
            ->orderBy('tanggal_ujian')
            ->orderBy('jam_mulai')
            ->get();

        return view('jadwal_ujian.jadwal-cetak', compact('jadwals'));
    }

    public function bulkDestroy(Request $request)
    {
        $count = JadwalUjian::count();
        if ($count === 0) {
            return redirect()->back()->with('error', 'Tidak ada jadwal ujian untuk dihapus.');
        }

        JadwalUjian::query()->delete();

        return redirect()->back()->with('success', "Berhasil menghapus {$count} jadwal ujian.");
    }
}