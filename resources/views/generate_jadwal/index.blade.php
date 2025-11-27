@extends('layouts.app')

@section('title', 'Generate Jadwal Ujian')
@section('page-title', 'Generate Jadwal Ujian Otomatis')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-magic text-purple-600 text-4xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Generate Jadwal Ujian Otomatis</h3>
            <p class="text-gray-600 mt-2">Sistem akan membuat jadwal ujian dan pembagian ruangan secara otomatis</p>
        </div>

        <form action="{{ route('generate-jadwal.generate') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Ujian *</label>
                    <select name="jenis_ujian" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                        <option value="">Pilih Jenis Ujian</option>
                        <option value="UTS">UTS (Ujian Tengah Semester)</option>
                        <option value="UAS">UAS (Ujian Akhir Semester)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Mulai *</label>
                    <input type="time" name="jam_mulai" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai *</label>
                    <input type="date" name="tanggal_selesai" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kelas *</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach($kelas as $k)
                    <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-purple-50 cursor-pointer">
                        <input type="checkbox" name="kelas_ids[]" value="{{ $k->id }}" class="form-checkbox text-purple-600">
                        <span class="text-sm">{{ $k->nama_kelas }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Mata Pelajaran *</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($mataPelajarans as $mapel)
                    <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-purple-50 cursor-pointer">
                        <input type="checkbox" name="mata_pelajaran_ids[]" value="{{ $mapel->id }}" class="form-checkbox text-purple-600">
                        <span class="text-sm">{{ $mapel->nama_mapel }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mt-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                    <div>
                        <p class="text-sm font-semibold text-blue-800">Informasi Generate</p>
                        <ul class="text-xs text-blue-700 mt-2 space-y-1">
                            <li>• Sistem akan mengatur jadwal agar tidak bentrok</li>
                            <li>• Pembagian ruangan disesuaikan dengan kapasitas</li>
                            <li>• Hari Sabtu dan Minggu akan dilewati</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <a href="{{ route('dashboard') }}" class="px-6 py-3 border rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-lg hover:shadow-xl">
                    <i class="fas fa-magic mr-2"></i>Generate Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection