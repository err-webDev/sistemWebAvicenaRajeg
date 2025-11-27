@extends('layouts.app')

@section('title', 'Detail Guru')
@section('page-title', 'Detail Guru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-8 py-6">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-green-600 text-3xl"></i>
                </div>
                <div class="text-white">
                    <h2 class="text-2xl font-bold">{{ $guru->nama_lengkap }}</h2>
                    <p class="text-green-100">NIP: {{ $guru->nip }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Data Pribadi</h3>
                    
                    <div>
                        <label class="text-sm font-semibold text-gray-500">Nama Lengkap</label>
                        <p class="text-gray-800 font-medium">{{ $guru->nama_lengkap }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500">NIP</label>
                        <p class="text-gray-800 font-medium">{{ $guru->nip }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500">Jenis Kelamin</label>
                        <p class="text-gray-800 font-medium">{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500">Tempat, Tanggal Lahir</label>
                        <p class="text-gray-800 font-medium">{{ $guru->tempat_lahir }}, {{ $guru->tanggal_lahir->format('d-m-Y') }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Data Akademik</h3>
                    
                    <div>
                        <label class="text-sm font-semibold text-gray-500">Mata Pelajaran</label>
                        <p class="text-gray-800 font-medium">{{ $guru->mataPelajaran?->nama_mapel ?? '-' }}</p>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 pt-4">Kontak</h3>

                    <div>
                        <label class="text-sm font-semibold text-gray-500">No. Telepon</label>
                        <p class="text-gray-800 font-medium">{{ $guru->no_telepon ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-500">Email</label>
                        <p class="text-gray-800 font-medium">{{ $guru->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('guru.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('guru.edit', $guru) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('guru.destroy', $guru) }}" method="POST" class="inline" id="delete-form">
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