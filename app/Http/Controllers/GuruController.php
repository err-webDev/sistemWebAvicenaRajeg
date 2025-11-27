<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\MataPelajaran; 
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::with('mataPelajaran'); 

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
        $validated = $request->validate([
            'nip' => 'required|string|max:20|unique:gurus',
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:100',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajarans,id', 
        ]);

        Guru::create($validated);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Guru $guru)
    {
        $guru->load('mataPelajaran'); 
        return view('guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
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
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajarans,id', 
        ]);

        $guru->update($validated);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}