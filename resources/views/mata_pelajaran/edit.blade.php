@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')
@section('page-title', 'Edit Mata Pelajaran')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('mata-pelajaran.update', $mataPelajaran) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Mapel *</label>
                    <input type="text" name="kode_mapel" value="{{ old('kode_mapel', $mataPelajaran->kode_mapel) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Mata Pelajaran *</label>
                    <input type="text" name="nama_mapel" value="{{ old('nama_mapel', $mataPelajaran->nama_mapel) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Mapel *</label>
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

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Guru Pengampu</label>
                    <div class="p-3 border rounded-lg bg-gray-50 h-40 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($gurus as $guru)
                            <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                                <input type="checkbox" name="guru_ids[]" value="{{ $guru->id }}" 
                                    class="form-checkbox h-4 w-4 text-blue-600 rounded"
                                    {{ (is_array(old('guru_ids')) && in_array($guru->id, old('guru_ids'))) || $mataPelajaran->gurus->contains($guru->id) ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700">{{ $guru->nama_lengkap }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8 pt-6 border-t">
                <a href="{{ route('mata-pelajaran.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100 font-medium text-gray-600">Batal</a>
                <button type="submit" class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 hover:shadow-lg transition font-medium">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>
@endsection