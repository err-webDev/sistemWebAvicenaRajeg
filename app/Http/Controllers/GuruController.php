<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\MataPelajaran; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk Transaction

class GuruController extends Controller
{
    public function index(Request $request)
    {
        // Ubah 'mataPelajaran' jadi 'mataPelajarans' (plural) karena 1 guru bisa banyak mapel
        $query = Guru::with('mataPelajarans'); 

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
        }

        $gurus = $query->latest()->paginate(15);
        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        $mataPelajarans = MataPelajaran::all(); 
        return view('guru.create', compact('mataPelajarans'));
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $validated = $request->validate([
            'nip' => 'required|string|max:20|unique:gurus',
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:100',
            
            // PERUBAHAN PENTING: Menerima Array ID Mapel
            'mata_pelajaran_ids' => 'nullable|array',
            'mata_pelajaran_ids.*' => 'exists:mata_pelajarans,id', 
        ]);

        // 2. Gunakan Transaksi Database (Agar aman)
        DB::transaction(function () use ($validated) {
            // Buat data guru (tanpa mapel dulu)
            // Kita filter array validated agar 'mata_pelajaran_ids' tidak ikut masuk ke tabel gurus
            $guruData = collect($validated)->except('mata_pelajaran_ids')->toArray();
            
            $guru = Guru::create($guruData);

            // 3. Simpan Relasi Many-to-Many (Attach)
            if (!empty($validated['mata_pelajaran_ids'])) {
                $guru->mataPelajarans()->attach($validated['mata_pelajaran_ids']);
            }
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Guru $guru)
    {
        $guru->load('mataPelajarans');
        return view('guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        // Load relasi agar checkbox terpilih otomatis saat edit
        $guru->load('mataPelajarans');
        $mataPelajarans = MataPelajaran::all(); 
        return view('guru.edit', compact('guru', 'mataPelajarans'));
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:20|unique:gurus,nip,' . $guru->id,
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:100',
            
            // Validasi Array
            'mata_pelajaran_ids' => 'nullable|array',
            'mata_pelajaran_ids.*' => 'exists:mata_pelajarans,id', 
        ]);

        DB::transaction(function () use ($request, $guru, $validated) {
            // Update data guru
            $guruData = collect($validated)->except('mata_pelajaran_ids')->toArray();
            $guru->update($guruData);

            // 4. Sync Relasi (Fitur Cerdas Laravel)
            // Sync akan otomatis hapus yang tidak dicentang, dan tambah yang dicentang baru
            $guru->mataPelajarans()->sync($request->mata_pelajaran_ids ?? []);
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        // Hapus relasi di tabel pivot dulu (biasanya otomatis jika pakai onDelete cascade di migrasi)
        $guru->mataPelajarans()->detach();
        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}