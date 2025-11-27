@extends('layouts.app')

@section('title', 'Edit Kelas')
@section('page-title', 'Edit Kelas')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('kelas.update', $kelas) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kelas *</label>
                    <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tingkat *</label>
                    <select name="tingkat" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                        <option value="X" {{ $kelas->tingkat == 'X' ? 'selected' : '' }}>X (Sepuluh)</option>
                        <option value="XI" {{ $kelas->tingkat == 'XI' ? 'selected' : '' }}>XI (Sebelas)</option>
                        <option value="XII" {{ $kelas->tingkat == 'XII' ? 'selected' : '' }}>XII (Dua Belas)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jurusan *</label>
                    <select name="jurusan_id" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                        @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" {{ $kelas->jurusan_id == $jurusan->id ? 'selected' : '' }}>
                            {{ $jurusan->nama_jurusan }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <a href="{{ route('kelas.index') }}" class="px-6 py-3 border rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-600">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection