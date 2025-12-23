@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')
@section('page-title', 'Data Mata Pelajaran')

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Daftar Mata Pelajaran</h3>
        <a href="{{ route('mata-pelajaran.create') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition flex items-center shadow-md">
            <i class="fas fa-plus mr-2"></i>Tambah Mapel
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-100">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-16">No</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-24">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Mapel</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-40">Jenis & Durasi</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Guru Pengampu</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($mataPelajarans as $index => $mapel)
                <tr class="hover:bg-purple-50/30 transition-colors bg-white">
                    <td class="px-6 py-4 text-sm text-gray-500 align-top">{{ $mataPelajarans->firstItem() + $index }}</td>
                    
                    <td class="px-6 py-4 align-top">
                        <span class="text-xs font-mono font-bold text-gray-600 bg-gray-100 px-2 py-1 rounded border border-gray-200">
                            {{ $mapel->kode_mapel }}
                        </span>
                    </td>

                    <td class="px-6 py-4 align-top">
                        <span class="font-bold text-gray-800 text-sm block">{{ $mapel->nama_mapel }}</span>
                    </td>

                    <td class="px-6 py-4 align-top">
                        <div class="flex flex-col items-start gap-1.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide border
                                {{ $mapel->jenis == 'Wajib' ? 'bg-green-50 text-green-700 border-green-100' : '' }}
                                {{ $mapel->jenis == 'Peminatan' ? 'bg-blue-50 text-blue-700 border-blue-100' : '' }}
                                {{ $mapel->jenis == 'Muatan Lokal' ? 'bg-yellow-50 text-yellow-700 border-yellow-100' : '' }}">
                                {{ $mapel->jenis }}
                            </span>
                            <div class="flex items-center text-xs text-gray-500 font-medium">
                                <i class="far fa-clock mr-1.5 opacity-70"></i> {{ $mapel->durasi_ujian }} Menit
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4 align-top">
                        @if($mapel->gurus->isNotEmpty())
                            <div class="flex flex-col gap-2">
                                {{-- Tampilkan maksimal 2 guru --}}
                                @foreach($mapel->gurus->take(2) as $guru)
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-[10px] font-bold text-white shadow-sm">
                                            {{ substr($guru->nama_lengkap, 0, 1) }}
                                        </div>
                                        <span class="text-xs font-medium text-gray-700 truncate max-w-[150px]" title="{{ $guru->nama_lengkap }}">
                                            {{ $guru->nama_lengkap }}
                                        </span>
                                    </div>
                                @endforeach

                                {{-- Jika lebih dari 2, tampilkan sisa --}}
                                @if($mapel->gurus->count() > 2)
                                    <div class="flex items-center gap-2 pl-1">
                                        <span class="text-[10px] font-semibold text-gray-400 bg-gray-50 px-2 py-0.5 rounded-full border border-gray-100">
                                            +{{ $mapel->gurus->count() - 2 }} pengajar lainnya
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="flex items-center gap-2 opacity-50">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-[10px] text-gray-500">
                                    <i class="fas fa-user-slash"></i>
                                </div>
                                <span class="text-xs italic text-gray-400">Belum ditentukan</span>
                            </div>
                        @endif
                    </td>
                    
                    <td class="px-6 py-4 relative text-right align-top">
                        <form action="{{ route('mata-pelajaran.destroy', $mapel) }}" method="POST" class="hidden" id="del-mapel-{{ $mapel->id }}">
                            @csrf @method('DELETE')
                        </form>

                        <button onclick="toggleActions(this)" class="text-slate-500 hover:text-slate-700 focus:outline-none">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>

                        <div class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg py-1 hidden z-10 border border-slate-200 text-left">
                            <a href="{{ route('mata-pelajaran.show', $mapel) }}" class="block px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 hover:text-blue-800">
                                <i class="fas fa-eye mr-2"></i> Lihat
                            </a>
                            <a href="{{ route('mata-pelajaran.edit', $mapel) }}" class="block px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 hover:text-yellow-800">
                                <i class="fas fa-edit mr-2"></i> Edit
                            </a>
                            <button type="button" onclick="if(confirm('Yakin ingin menghapus mapel ini?')) document.getElementById('del-mapel-{{ $mapel->id }}').submit();" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-800">
                                <i class="fas fa-trash mr-2"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-12 text-gray-500">
                    <div class="flex flex-col items-center justify-center">
                        <i class="far fa-folder-open text-3xl mb-3 text-gray-300"></i>
                        <p class="text-sm">Belum ada data mata pelajaran.</p>
                    </div>
                </td></tr>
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