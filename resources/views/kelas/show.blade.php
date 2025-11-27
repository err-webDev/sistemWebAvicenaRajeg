@extends('layouts.app')

@section('title', 'Detail Kelas')
@section('page-title', 'Detail Kelas')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-pink-600 px-8 py-6">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-purple-600 text-3xl"></i>
                </div>
                <div class="text-white">
                    <h2 class="text-2xl font-bold">{{ $kelas->nama_kelas }}</h2>
                    <p class="text-purple-100">{{ $kelas->jurusan->nama_jurusan ?? '' }} - {{ $kelas->tahun_ajaran }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="text-sm font-semibold text-gray-500">Nama Kelas</label>
                    <p class="text-gray-800 font-medium text-lg">{{ $kelas->nama_kelas }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Tingkat</label>
                    <p class="text-gray-800 font-medium">{{ $kelas->tingkat }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Jurusan</label>
                    <p class="text-gray-800 font-medium">{{ $kelas->jurusan->nama_jurusan ?? '-' }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Kapasitas</label>
                    <p class="text-gray-800 font-medium">{{ $kelas->kapasitas }}</p>
                </div>
            </div>

            <div class="border-t pt-6">
                <label class="text-sm font-semibold text-gray-500 mb-3 block">Daftar Siswa ({{ $kelas->siswas->count() }})</label>
                @if($kelas->siswas->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($kelas->siswas as $siswa)
                    <div class="p-3 bg-gray-50 rounded-lg border flex items-center space-x-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $siswa->nama }}</p>
                            <p class="text-xs text-gray-500">NIS: {{ $siswa->nis }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 italic">Belum ada siswa</p>
                @endif
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('kelas.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('kelas.edit', $kelas) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('kelas.destroy', $kelas) }}" method="POST" class="inline" id="delete-form">
                        @csrf @method('DELETE')
                        <button type="button" onclick="confirmDelete('delete-form')" class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600">
                            <i class="fas fa-trash mr-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection