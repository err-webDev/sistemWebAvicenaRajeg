@extends('layouts.app')

@section('title', 'Data Guru')
@section('page-title', 'Data Guru')
@section('page-subtitle', 'Kelola data guru SMK Avicena')

@section('content')
<div class="animate-fade-in">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Daftar Guru</h3>
            <a href="{{ route('guru.create') }}" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition flex items-center">
                <i class="fas fa-plus mr-2"></i>Tambah Guru
            </a>
        </div>

        <form method="GET" action="{{ route('guru.index') }}" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIP atau nama..." 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                <button type="submit" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                <a href="{{ route('guru.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center">
                    <i class="fas fa-redo mr-2"></i>Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mata Pelajaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Kelamin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Telp</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($gurus as $index => $guru)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $gurus->firstItem() + $index }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $guru->nip }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $guru->nama_lengkap }}</td>
                        
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="flex flex-wrap gap-1">
                                @forelse($guru->mataPelajarans as $mapel)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $mapel->nama_mapel }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 italic text-xs">-</span>
                                @endforelse
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $guru->no_telepon ?? '-' }}</td>
                        
                        <td class="px-6 py-4 relative text-right">
                            <form action="{{ route('guru.destroy', $guru) }}" method="POST" class="hidden" id="del-{{ $guru->id }}">
                                @csrf @method('DELETE')
                            </form>

                            <button onclick="toggleActions(this)" class="text-slate-500 hover:text-slate-700 focus:outline-none">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>

                            <div class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg py-1 hidden z-10 border border-slate-200 text-left">
                                <a href="{{ route('guru.show', $guru) }}" class="block px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 hover:text-blue-800">
                                    <i class="fas fa-eye mr-2"></i> Lihat
                                </a>
                                <a href="{{ route('guru.edit', $guru) }}" class="block px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 hover:text-yellow-800">
                                    <i class="fas fa-edit mr-2"></i> Edit
                                </a>
                                <button type="button" onclick="confirmDelete('del-{{ $guru->id }}')" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-800">
                                    <i class="fas fa-trash mr-2"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data guru</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $gurus->links() }}</div>
    </div>
</div>

<script>
    document.addEventListener('click', function(e) {
        const dropdowns = document.querySelectorAll('.absolute.right-0.mt-1');
        dropdowns.forEach(d => {
            if (!d.contains(e.target) && !e.target.closest('button[onclick*="toggleActions"]')) {
                d.classList.add('hidden');
            }
        });
    });

    function toggleActions(button) {
        const dropdown = button.nextElementSibling;
        document.querySelectorAll('.absolute.right-0.mt-1').forEach(d => {
            if (d !== dropdown) d.classList.add('hidden');
        });
        dropdown.classList.toggle('hidden');
    }
</script>
@endsection