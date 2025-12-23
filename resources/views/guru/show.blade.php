@extends('layouts.app')

@section('title', 'Detail Guru')
@section('page-title', 'Detail Guru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-8 py-8">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-lg border-4 border-white/30">
                    <i class="fas fa-chalkboard-teacher text-purple-600 text-4xl"></i>
                </div>
                <div class="text-white text-center md:text-left">
                    <h2 class="text-3xl font-bold">{{ $guru->nama_lengkap }}</h2>
                    <p class="text-purple-100 text-lg opacity-90 mt-1">NIP. {{ $guru->nip }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                            <i class="fas fa-user text-purple-500 mr-2"></i> Data Pribadi
                        </h3>
                        <div class="space-y-4">
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-sm font-semibold text-gray-500">Jenis Kelamin</span>
                                <span class="col-span-2 text-gray-800">{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-sm font-semibold text-gray-500">TTL</span>
                                <span class="col-span-2 text-gray-800">{{ $guru->tempat_lahir }}, {{ $guru->tanggal_lahir->isoFormat('D MMMM Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                            <i class="fas fa-address-book text-purple-500 mr-2"></i> Kontak
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-gray-500">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <span class="text-gray-800">{{ $guru->no_telepon ?? '-' }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-gray-500">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <span class="text-gray-800">{{ $guru->email ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <i class="fas fa-book-open text-purple-500 mr-2"></i> Mata Pelajaran Diampu
                    </h3>
                    
                    @if($guru->mataPelajarans->isNotEmpty())
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($guru->mataPelajarans as $mapel)
                                <div class="p-3 border border-gray-200 rounded-lg bg-gray-50 flex items-center justify-between">
                                    <div>
                                        <span class="block font-bold text-gray-800">{{ $mapel->nama_mapel }}</span>
                                        <span class="text-xs text-gray-500 font-mono">{{ $mapel->kode_mapel }}</span>
                                    </div>
                                    <span class="text-xs px-2 py-1 bg-white border rounded text-gray-500">
                                        {{ $mapel->jenis }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center border-2 border-dashed border-gray-200 rounded-lg text-gray-400">
                            <i class="far fa-folder-open text-2xl mb-2"></i>
                            <p>Belum ada mata pelajaran yang diampu.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex justify-between items-center mt-10 pt-6 border-t border-gray-100">
                <a href="{{ route('guru.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-600 font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('guru.edit', $guru) }}" class="px-5 py-2.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 shadow-md hover:shadow-lg transition">
                        <i class="fas fa-edit mr-2"></i>Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection