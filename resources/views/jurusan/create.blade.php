@extends('layouts.app')

@section('title', 'Tambah Jurusan')
@section('page-title', 'Tambah Jurusan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Jurusan <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_jurusan" value="{{ old('kode_jurusan') }}" placeholder="Contoh: TKJ"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 @error('kode_jurusan') border-red-500 @enderror" required>
                    @error('kode_jurusan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Jurusan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan') }}" placeholder="Contoh: Teknik Komputer dan Jaringan"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 @error('nama_jurusan') border-red-500 @enderror" required>
                    @error('nama_jurusan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <a href="{{ route('jurusan.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">Batal</a>
                <button type="submit" class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection