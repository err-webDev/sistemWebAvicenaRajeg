@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold">Daftar Kelas</h3>
        <a href="{{ route('kelas.create') }}" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
            <i class="fas fa-plus mr-2"></i>Tambah Kelas
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tingkat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jurusan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kapasitas</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($kelas as $index => $k)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $kelas->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $k->nama_kelas }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-semibold">{{ $k->tingkat }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">{{ $k->jurusan->nama_jurusan ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4">{{ $k->kapasitas }}</td>
                    <td class="px-6 py-4 relative">
                        <!-- Form Hapus Tersembunyi -->
                        <form action="{{ route('kelas.destroy', $k) }}" method="POST" class="hidden" id="del-{{ $k->id }}">
                            @csrf @method('DELETE')
                        </form>

                        <!-- Dropdown Trigger -->
                        <button onclick="toggleActions(this)" class="text-slate-500 hover:text-slate-700 focus:outline-none">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg py-1 hidden z-10 border border-slate-200">
                            <a href="{{ route('kelas.show', $k) }}" class="block px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 hover:text-blue-800">
                                <i class="fas fa-eye mr-2"></i> Lihat
                            </a>
                            <a href="{{ route('kelas.edit', $k) }}" class="block px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 hover:text-yellow-800">
                                <i class="fas fa-edit mr-2"></i> Edit
                            </a>
                            <button type="button" onclick="confirmDelete('del-{{ $k->id }}')" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-800">
                                <i class="fas fa-trash mr-2"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-gray-500">Tidak ada data kelas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $kelas->links() }}</div>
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