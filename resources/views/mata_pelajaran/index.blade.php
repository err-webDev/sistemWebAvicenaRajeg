@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')
@section('page-title', 'Data Mata Pelajaran')

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold">Daftar Mata Pelajaran</h3>
        <a href="{{ route('mata-pelajaran.create') }}" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
            <i class="fas fa-plus mr-2"></i>Tambah Mata Pelajaran
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Mapel</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Guru Pengampu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durasi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($mataPelajarans as $index => $mapel)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $mataPelajarans->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $mapel->kode_mapel }}</td>
                    <td class="px-6 py-4">{{ $mapel->nama_mapel }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($mapel->gurus->isNotEmpty())
                            {{ $mapel->gurus->pluck('nama_lengkap')->join(', ') }}
                        @else
                            <span class="text-gray-400">Belum ada</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $mapel->jenis == 'Wajib' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $mapel->jenis == 'Peminatan' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $mapel->jenis == 'Muatan Lokal' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                            {{ $mapel->jenis }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $mapel->durasi_ujian }} menit</td>
                    <td class="px-6 py-4 relative">
                        <!-- Form Hapus Tersembunyi -->
                        <form action="{{ route('mata-pelajaran.destroy', $mapel) }}" method="POST" class="hidden" id="del-{{ $mapel->id }}">
                            @csrf @method('DELETE')
                        </form>

                        <!-- Dropdown Trigger -->
                        <button onclick="toggleActions(this)" class="text-slate-500 hover:text-slate-700 focus:outline-none">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg py-1 hidden z-10 border border-slate-200">
                            <a href="{{ route('mata-pelajaran.show', $mapel) }}" class="block px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 hover:text-blue-800">
                                <i class="fas fa-eye mr-2"></i> Lihat
                            </a>
                            <a href="{{ route('mata-pelajaran.edit', $mapel) }}" class="block px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 hover:text-yellow-800">
                                <i class="fas fa-edit mr-2"></i> Edit
                            </a>
                            <button type="button" onclick="confirmDelete('del-{{ $mapel->id }}')" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-800">
                                <i class="fas fa-trash mr-2"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-gray-500">Tidak ada data mata pelajaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $mataPelajarans->links() }}</div>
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