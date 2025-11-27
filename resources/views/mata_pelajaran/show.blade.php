@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')
@section('page-title', 'Detail Mata Pelajaran')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-8 py-6">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-book text-orange-600 text-3xl"></i>
                </div>
                <div class="text-white">
                    <h2 class="text-2xl font-bold">{{ $mataPelajaran->nama_mapel }}</h2>
                    <p class="text-orange-100">Kode: {{ $mataPelajaran->kode_mapel }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-500">Nama Mata Pelajaran</label>
                    <p class="text-gray-800 font-medium text-lg">{{ $mataPelajaran->nama_mapel }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Kode</label>
                    <p class="text-gray-800 font-medium">{{ $mataPelajaran->kode_mapel }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Guru Pengampu</label>
                    <div class="mt-1">
                        @if($mataPelajaran->gurus->isNotEmpty())
                            <ul class="space-y-1">
                                @foreach($mataPelajaran->gurus as $guru)
                                    <li class="flex items-center space-x-2">
                                        <i class="fas fa-user text-gray-500 text-xs"></i>
                                        <span>{{ $guru->nama_lengkap }} ({{ $guru->nip ?? '-' }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 italic">Belum ada guru yang mengampu</p>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Jenis</label>
                    <p class="text-gray-800 font-medium">{{ $mataPelajaran->jenis }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Durasi Ujian</label>
                    <p class="text-gray-800 font-medium">{{ $mataPelajaran->durasi_ujian }} menit</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Keterangan</label>
                    <p class="text-gray-800">{{ $mataPelajaran->keterangan ?? '-' }}</p>
                </div>
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('mata-pelajaran.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('mata-pelajaran.edit', $mataPelajaran) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('mata-pelajaran.destroy', $mataPelajaran) }}" method="POST" class="inline" id="delete-form">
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