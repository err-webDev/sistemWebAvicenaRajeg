@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')
@section('page-title', 'Detail Mata Pelajaran')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-8 py-8 text-white flex justify-between items-center">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/30">
                    <i class="fas fa-book-open text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-3xl font-bold">{{ $mataPelajaran->nama_mapel }}</h2>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="bg-white/20 px-3 py-1 rounded-full text-sm font-mono tracking-wide">{{ $mataPelajaran->kode_mapel }}</span>
                        <span class="bg-black/20 px-3 py-1 rounded-full text-sm font-medium">{{ $mataPelajaran->jenis }}</span>
                    </div>
                </div>
            </div>
            <div class="hidden md:block text-right opacity-80">
                <p class="text-sm uppercase tracking-widest font-bold">Durasi Ujian</p>
                <p class="text-4xl font-bold">{{ $mataPelajaran->durasi_ujian }} <span class="text-base font-normal">Menit</span></p>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="md:col-span-2 space-y-8">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                            <i class="fas fa-chalkboard-teacher text-orange-500 mr-2"></i> Guru Pengampu
                        </h3>
                        
                        @if($mataPelajaran->gurus->isNotEmpty())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($mataPelajaran->gurus as $guru)
                                    <a href="{{ route('guru.show', $guru) }}" class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-orange-300 hover:shadow-sm transition bg-gray-50 group">
                                        <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold mr-3 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                                            {{ substr($guru->nama_lengkap, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800">{{ $guru->nama_lengkap }}</p>
                                            <p class="text-xs text-gray-500">{{ $guru->nip }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6 bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg text-center text-gray-500">
                                <i class="fas fa-user-slash text-2xl mb-2"></i>
                                <p>Belum ada guru yang ditugaskan untuk mapel ini.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-orange-50 p-5 rounded-xl border border-orange-100">
                        <h4 class="font-bold text-orange-800 mb-3 text-sm uppercase">Statistik</h4>
                        <ul class="space-y-3">
                            <li class="flex justify-between text-sm">
                                <span class="text-gray-600">Total Guru</span>
                                <span class="font-bold text-gray-900">{{ $mataPelajaran->gurus->count() }} Orang</span>
                            </li>
                            <li class="flex justify-between text-sm">
                                <span class="text-gray-600">Terjadwal di</span>
                                <span class="font-bold text-gray-900">{{ $mataPelajaran->jadwalUjians->count() }} Sesi</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center mt-10 pt-6 border-t border-gray-100">
                <a href="{{ route('mata-pelajaran.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-600 font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('mata-pelajaran.edit', $mataPelajaran) }}" class="px-5 py-2.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 shadow-md hover:shadow-lg transition">
                        <i class="fas fa-edit mr-2"></i>Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection