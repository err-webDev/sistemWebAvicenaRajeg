@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')
@section('page-subtitle', 'Informasi lengkap siswa')

@section('content')
<div class="animate-fade-in">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-8 py-6">
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-user-graduate text-purple-600 text-3xl"></i>
                    </div>
                    <div class="text-white">
                        <h2 class="text-2xl font-bold">{{ $siswa->nama }}</h2>
                        <p class="text-purple-100">NIS: {{ $siswa->nis }}</p>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Data Pribadi -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Data Pribadi</h3>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-500">Nama Lengkap</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->nama }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">NIS</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->nis }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">Jenis Kelamin</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">Tempat, Tanggal Lahir</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir->format('d-m-Y') }}</p>
                        </div>

                    </div>

                    <!-- Data Akademik & Kontak -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Data Akademik</h3>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-500">Kelas</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">Jurusan</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->kelas->jurusan->nama_jurusan ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">Tingkat</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->kelas->tingkat ?? '-' }}</p>
                        </div>

                        <h3 class="text-lg font-bold text-gray-800 border-b pb-2 pt-4">Kontak</h3>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">No. Telepon</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->no_telepon ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-500">Email</label>
                            <p class="text-gray-800 font-medium">{{ $siswa->email ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between items-center mt-8 pt-6 border-t">
                    <a href="{{ route('siswa.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <div class="flex space-x-3">
                        <a href="{{ route('siswa.edit', $siswa) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                        <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" class="inline" id="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete('delete-form')" class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                <i class="fas fa-trash mr-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection