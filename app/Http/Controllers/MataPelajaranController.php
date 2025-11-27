<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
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
        ]);

        MataPelajaran::create($validated);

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
            'keterangan' => 'nullable|string',
        ]);

        $mataPelajaran->update($validated);

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}