@extends('layouts.app')

@section('title', 'Detail Jurusan')
@section('page-title', 'Detail Jurusan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-cyan-600 px-8 py-6">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-building text-blue-600 text-3xl"></i>
                </div>
                <div class="text-white">
                    <h2 class="text-2xl font-bold">{{ $jurusan->nama_jurusan }}</h2>
                    <p class="text-blue-100">Kode: {{ $jurusan->kode_jurusan }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="space-y-6">
                <div>
                    <label class="text-sm font-semibold text-gray-500">Nama Jurusan</label>
                    <p class="text-gray-800 font-medium text-lg">{{ $jurusan->nama_jurusan }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Kode Jurusan</label>
                    <p class="text-gray-800 font-medium">{{ $jurusan->kode_jurusan }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500 mb-2 block">Daftar Kelas</label>
                    @if($jurusan->kelas->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($jurusan->kelas as $kelas)
                        <div class="p-3 bg-gray-50 rounded-lg border">
                            <p class="font-semibold text-gray-800">{{ $kelas->nama_kelas }}</p>
                            <p class="text-xs text-gray-500">{{ $kelas->tahun_ajaran }}</p>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-500 italic">Belum ada kelas</p>
                    @endif
                </div>
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('jurusan.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('jurusan.edit', $jurusan) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('jurusan.destroy', $jurusan) }}" method="POST" class="inline" id="delete-form">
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