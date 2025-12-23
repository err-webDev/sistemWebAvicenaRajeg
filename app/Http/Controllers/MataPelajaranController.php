<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Penting untuk Transaction

class MataPelajaranController extends Controller
{
    public function index()
    {
        // Eager load 'gurus' agar kita bisa lihat siapa pengajarnya di tabel index
        $mataPelajarans = MataPelajaran::with('gurus')->latest()->paginate(10);
        return view('mata_pelajaran.index', compact('mataPelajarans'));
    }

    public function create()
    {
        $gurus = Guru::all();
        return view('mata_pelajaran.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajarans',
            'nama_mapel' => 'required|string|max:100',
            'jenis' => 'required|in:Wajib,Peminatan,Muatan Lokal',
            'durasi_ujian' => 'required|integer|min:30|max:240',
            'keterangan' => 'nullable|string',
            // Validasi Array Guru (Bisa memilih lebih dari 1 guru)
            'guru_ids' => 'nullable|array',
            'guru_ids.*' => 'exists:gurus,id',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // 1. Simpan Data Mapel
            $mapelData = collect($validated)->except('guru_ids')->toArray();
            $mapel = MataPelajaran::create($mapelData);

            // 2. Simpan Relasi Guru (Jika admin memilih guru saat create mapel)
            if (!empty($request->guru_ids)) {
                $mapel->gurus()->attach($request->guru_ids);
            }
        });

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->load('gurus');
        return view('mata_pelajaran.show', compact('mataPelajaran'));
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        // Load relasi gurus agar checkbox/select terpilih otomatis
        $mataPelajaran->load('gurus');
        $gurus = Guru::all();
        
        return view('mata_pelajaran.edit', compact('mataPelajaran', 'gurus'));
    }

    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajarans,kode_mapel,' . $mataPelajaran->id,
            'nama_mapel' => 'required|string|max:100',
            'jenis' => 'required|in:Wajib,Peminatan,Muatan Lokal',
            'durasi_ujian' => 'required|integer|min:30|max:240',
            // Validasi Array Guru
            'guru_ids' => 'nullable|array',
            'guru_ids.*' => 'exists:gurus,id',
        ]);

        DB::transaction(function () use ($request, $mataPelajaran, $validated) {
            // 1. Update Data Mapel
            $mapelData = collect($validated)->except('guru_ids')->toArray();
            $mataPelajaran->update($mapelData);

            // 2. Sync Relasi Guru
            // Sync akan menghapus guru lama yang tidak dicentang, dan menambah yang baru
            $mataPelajaran->gurus()->sync($request->guru_ids ?? []);
        });

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        // CEK PENTING: Jangan hapus Mapel jika sudah ada di Jadwal Ujian
        // Asumsi relasi di model MataPelajaran adalah public function jadwalUjians()
        if ($mataPelajaran->jadwalUjians()->exists()) {
            return back()->with('error', 'Gagal hapus! Mata pelajaran ini sedang digunakan dalam jadwal ujian aktif. Hapus jadwalnya terlebih dahulu.');
        }

        // Hapus relasi di tabel pivot (guru_mata_pelajaran)
        $mataPelajaran->gurus()->detach();
        
        // Hapus Mapel
        $mataPelajaran->delete();

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}