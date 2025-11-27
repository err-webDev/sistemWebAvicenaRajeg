@extends('layouts.app')

@section('title', 'Detail Jadwal Ujian')
@section('page-title', 'Detail Jadwal Ujian')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-cyan-500 to-blue-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-cyan-600 text-3xl"></i>
                    </div>
                    <div class="text-white">
                        <h2 class="text-2xl font-bold">{{ $jadwalUjian->mataPelajaran->nama_mapel }}</h2>
                        <p class="text-cyan-100">{{ $jadwalUjian->kelas->nama_kelas }} - {{ $jadwalUjian->tanggal_ujian->format('d F Y') }}</p>
                    </div>
                </div>
                <span class="px-4 py-2 bg-white/20 text-white rounded-lg font-semibold">{{ $jadwalUjian->jenis_ujian }}</span>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-500">Mata Pelajaran</label>
                    <p class="text-gray-800 font-medium text-lg">{{ $jadwalUjian->mataPelajaran->nama_mapel }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Guru Pengampu</label>
                    <p class="text-gray-800 font-medium">{{ $jadwalUjian->guru->nama_lengkap ?? '-' }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Kelas</label>
                    <p class="text-gray-800 font-medium">{{ $jadwalUjian->kelas->nama_kelas }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Jurusan</label>
                    <p class="text-gray-800 font-medium">{{ $jadwalUjian->kelas->jurusan->nama_jurusan ?? '-' }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Ruangan</label>
                    <p class="text-gray-800 font-medium">{{ $jadwalUjian->ruangan->nama_ruangan }} (Kapasitas: {{ $jadwalUjian->ruangan->kapasitas }})</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Jenis Ujian</label>
                    <p class="text-gray-800 font-medium">{{ $jadwalUjian->jenis_ujian }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Tanggal</label>
                    <p class="text-gray-800 font-medium">{{ $jadwalUjian->tanggal_ujian->format('d F Y') }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Waktu</label>
                    <p class="text-gray-800 font-medium">{{ $jadwalUjian->jam_mulai }} - {{ $jadwalUjian->jam_selesai }} WIB</p>
                </div>

                @if($jadwalUjian->keterangan)
                <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-gray-500">Keterangan</label>
                    <p class="text-gray-800">{{ $jadwalUjian->keterangan }}</p>
                </div>
                @endif
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('jadwal-ujian.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <button onclick="window.print()" class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </button>
                    <a href="{{ route('jadwal-ujian.edit', $jadwalUjian) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('jadwal-ujian.destroy', $jadwalUjian) }}" method="POST" class="inline" id="delete-form">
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