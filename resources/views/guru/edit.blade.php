@extends('layouts.app')

@section('title', 'Edit Guru')
@section('page-title', 'Edit Guru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('guru.update', $guru) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">NIP *</label>
                    <input type="text" name="nip" value="{{ old('nip', $guru->nip) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $guru->nama_lengkap) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                        <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat Lahir *</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $guru->tanggal_lahir->format('Y-m-d')) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Mata Pelajaran yang Diampu</label>
                    <div class="p-4 border rounded-lg bg-gray-50 max-h-60 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($mataPelajarans as $mapel)
                            <label class="flex items-center space-x-3 cursor-pointer hover:bg-gray-100 p-2 rounded transition-colors">
                                <input type="checkbox" name="mata_pelajaran_ids[]" value="{{ $mapel->id }}" 
                                    class="form-checkbox h-5 w-5 text-purple-600 rounded focus:ring-purple-500"
                                    {{-- Cek Relasi: Jika validasi gagal pakai old(), jika tidak cek database --}}
                                    {{ (is_array(old('mata_pelajaran_ids')) && in_array($mapel->id, old('mata_pelajaran_ids'))) || $guru->mataPelajarans->contains($mapel->id) ? 'checked' : '' }}>
                                <div>
                                    <span class="text-gray-800 font-medium block">{{ $mapel->nama_mapel }}</span>
                                    <span class="text-gray-500 text-xs block">{{ $mapel->kode_mapel }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">No. Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $guru->no_telepon) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $guru->email) }}" 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8 pt-6 border-t">
                <a href="{{ route('guru.index') }}" class="px-6 py-3 border rounded-lg hover:bg-gray-100 font-medium text-gray-600">Batal</a>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-lg hover:shadow-lg transition-all font-medium">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>
@endsection