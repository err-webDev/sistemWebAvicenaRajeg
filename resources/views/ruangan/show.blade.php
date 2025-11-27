@extends('layouts.app')

@section('title', 'Detail Ruangan')
@section('page-title', 'Detail Ruangan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-8 py-6">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-door-open text-indigo-600 text-3xl"></i>
                </div>
                <div class="text-white">
                    <h2 class="text-2xl font-bold">{{ $ruangan->nama_ruangan }}</h2>
                    <p class="text-indigo-100">Kode: {{ $ruangan->kode_ruangan }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-500">Nama Ruangan</label>
                    <p class="text-gray-800 font-medium text-lg">{{ $ruangan->nama_ruangan }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Kode Ruangan</label>
                    <p class="text-gray-800 font-medium">{{ $ruangan->kode_ruangan }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Kapasitas</label>
                    <p class="text-gray-800 font-medium">{{ $ruangan->kapasitas }} orang</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Lokasi</label>
                    <p class="text-gray-800 font-medium">{{ $ruangan->lokasi ?? '-' }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Status</label>
                    <p>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            {{ $ruangan->status == 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $ruangan->status }}
                        </span>
                    </p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-500">Keterangan</label>
                    <p class="text-gray-800">{{ $ruangan->keterangan ?? '-' }}</p>
                </div>
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('ruangan.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('ruangan.edit', $ruangan) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('ruangan.destroy', $ruangan) }}" method="POST" class="inline" id="delete-form">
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