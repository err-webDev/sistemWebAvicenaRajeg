@extends('layouts.app')

@section('title', 'Preview Generate Jadwal')
@section('page-title', 'Preview Generate Jadwal')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-eye text-purple-600 text-4xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Preview Jadwal yang Akan Di-generate</h3>
            <p class="text-gray-600 mt-2">Review jadwal sebelum disimpan ke database</p>
        </div>

        <!-- Summary Info -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600">Jenis Ujian</p>
                <p class="text-lg font-bold text-blue-600">{{ $validated['jenis_ujian'] }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600">Tanggal Mulai</p>
                <p class="text-lg font-bold text-green-600">{{ \Carbon\Carbon::parse($validated['tanggal_mulai'])->format('d M Y') }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600">Tanggal Selesai</p>
                <p class="text-lg font-bold text-purple-600">{{ \Carbon\Carbon::parse($validated['tanggal_selesai'])->format('d M Y') }}</p>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600">Jam Mulai</p>
                <p class="text-lg font-bold text-orange-600">{{ $validated['jam_mulai'] }}</p>
            </div>
        </div>

        <!-- Preview Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ruangan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-info-circle text-3xl mb-2"></i>
                            <p>Preview akan ditampilkan setelah proses generate selesai</p>
                            <p class="text-sm mt-2">Klik tombol "Generate Jadwal" untuk melanjutkan</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-center mt-8">
            <a href="{{ route('generate-jadwal.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <form action="{{ route('generate-jadwal.generate') }}" method="POST">
                @csrf
                <input type="hidden" name="tanggal_mulai" value="{{ $validated['tanggal_mulai'] }}">
                <input type="hidden" name="tanggal_selesai" value="{{ $validated['tanggal_selesai'] }}">
                <input type="hidden" name="jam_mulai" value="{{ $validated['jam_mulai'] }}">
                <input type="hidden" name="jenis_ujian" value="{{ $validated['jenis_ujian'] }}">
                @foreach($validated['kelas_ids'] as $kelasId)
                <input type="hidden" name="kelas_ids[]" value="{{ $kelasId }}">
                @endforeach
                @foreach($validated['mata_pelajaran_ids'] as $mapelId)
                <input type="hidden" name="mata_pelajaran_ids[]" value="{{ $mapelId }}">
                @endforeach
                
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-lg hover:shadow-xl">
                    <i class="fas fa-magic mr-2"></i>Konfirmasi & Generate
                </button>
            </form>
        </div>
    </div>
</div>
@endsection