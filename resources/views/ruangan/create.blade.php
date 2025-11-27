@extends('layouts.app')

@section('title', 'Tambah Ruangan')
@section('page-title', 'Tambah Ruangan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('ruangan.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Ruangan <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_ruangan" value="{{ old('kode_ruangan') }}" placeholder="Contoh: R101"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Ruangan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_ruangan" value="{{ old('nama_ruangan') }}" placeholder="Contoh: Ruang 101"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kapasitas <span class="text-red-500">*</span></label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas') }}" min="1" placeholder="Jumlah siswa"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Lantai 1 / Gedung A"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Penuh">Penuh</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <a href="{{ route('ruangan.index') }}" class="px-6 py-3 border rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection