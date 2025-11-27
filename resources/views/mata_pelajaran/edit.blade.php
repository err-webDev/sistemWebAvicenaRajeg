@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')
@section('page-title', 'Edit Mata Pelajaran')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('mata-pelajaran.update', $mataPelajaran) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Mata Pelajaran *</label>
                    <input type="text" name="kode_mapel" value="{{ old('kode_mapel', $mataPelajaran->kode_mapel) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Mata Pelajaran *</label>
                    <input type="text" name="nama_mapel" value="{{ old('nama_mapel', $mataPelajaran->nama_mapel) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis *</label>
                    <select name="jenis" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                        <option value="Wajib" {{ old('jenis', $mataPelajaran->jenis) == 'Wajib' ? 'selected' : '' }}>Wajib</option>
                        <option value="Peminatan" {{ old('jenis', $mataPelajaran->jenis) == 'Peminatan' ? 'selected' : '' }}>Peminatan</option>
                        <option value="Muatan Lokal" {{ old('jenis', $mataPelajaran->jenis) == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Durasi Ujian (menit) *</label>
                    <input type="number" name="durasi_ujian" value="{{ old('durasi_ujian', $mataPelajaran->durasi_ujian) }}" min="30" max="240"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500">{{ old('keterangan', $mataPelajaran->keterangan) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <a href="{{ route('mata-pelajaran.index') }}" class="px-6 py-3 border rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection