@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')
@section('page-title', 'Tambah Mata Pelajaran')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('mata-pelajaran.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Mata Pelajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_mapel" value="{{ old('kode_mapel') }}" placeholder="Contoh: MTK"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" placeholder="Contoh: Matematika"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <!-- ❌ DIHAPUS: Bagian Guru Pengampu -->

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis <span class="text-red-500">*</span></label>
                    <select name="jenis" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                        <option value="">Pilih Jenis</option>
                        <option value="Wajib" {{ old('jenis') == 'Wajib' ? 'selected' : '' }}>Wajib</option>
                        <option value="Peminatan" {{ old('jenis') == 'Peminatan' ? 'selected' : '' }}>Peminatan</option>
                        <option value="Muatan Lokal" {{ old('jenis') == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Durasi Ujian (menit) <span class="text-red-500">*</span></label>
                    <input type="number" name="durasi_ujian" value="{{ old('durasi_ujian', 90) }}" min="30" max="240"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <a href="{{ route('mata-pelajaran.index') }}" class="px-6 py-3 border rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection