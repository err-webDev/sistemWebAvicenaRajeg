@extends('layouts.app')

@section('title', 'Jadwal Ujian')
@section('page-title', 'Jadwal Ujian')
@section('page-subtitle', 'Kelola jadwal ujian SMK Avicena')

@section('content')
<div class="animate-fade-in">
    <!-- Action Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <!--  Tambah & Hapus -->
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('jadwal-ujian.create') }}" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Jadwal
                </a>

                <!-- Form tersembunyi untuk bulk delete -->
                <form id="bulkDeleteForm" method="POST" action="{{ route('jadwal-ujian.bulk-delete') }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>

                <button 
                    type="button" 
                    onclick="confirmDelete('bulkDeleteForm')" 
                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition flex items-center">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus Semua Jadwal
                </button>
            </div>

            <!-- Cetak  -->
            <a href="{{ route('jadwal-ujian.cetak') }}" target="_blank" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition flex items-center justify-center whitespace-nowrap">
                <i class="fas fa-print mr-2"></i>
                Cetak Jadwal Ujian
            </a>
        </div>

    <!-- Jadwal List -->
    <div class="space-y-4">
        @forelse($jadwals as $jadwal)
        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $jadwal->jenis_ujian == 'UTS' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $jadwal->jenis_ujian == 'UAS' ? 'bg-green-100 text-green-700' : '' }}
                        ">
                            {{ $jadwal->jenis_ujian }}
                        </span>
                        <h5 class="font-bold text-gray-800 text-lg">{{ $jadwal->mataPelajaran->nama_mapel }}</h5>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
                        <div>
                            <i class="fas fa-user-graduate text-purple-500 mr-2"></i>
                            <span>{{ $jadwal->guru->nama_lengkap ?? 'Belum ada guru' }}</span>
                        </div>
                        <div>
                            <i class="fas fa-calendar text-purple-500 mr-2"></i>
                            <span>{{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->format('d M Y') }}</span>
                        </div>
                        <div>
                            <i class="fas fa-clock text-purple-500 mr-2"></i>
                            <span>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                        </div>
                        <div>
                            <i class="fas fa-users text-purple-500 mr-2"></i>
                            <span>{{ $jadwal->kelas->nama_kelas }}</span>
                        </div>
                        <div>
                            <i class="fas fa-door-open text-purple-500 mr-2"></i>
                            <span>{{ $jadwal->ruangan->kode_ruangan ?? $jadwal->ruangan->nama_ruangan }}</span>
                        </div>
                    </div>
                    
                    @if($jadwal->keterangan)
                    <div class="mt-2 text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        {{ $jadwal->keterangan }}
                    </div>
                    @endif
                </div>
                
                <div class="px-6 py-4 relative">
                    <!-- Form Hapus Tersembunyi -->
                    <form action="{{ route('jadwal-ujian.destroy', $jadwal) }}" method="POST" class="hidden" id="del-{{ $jadwal->id }}">
                        @csrf @method('DELETE')
                    </form>

                    <!-- Dropdown Trigger -->
                    <button onclick="toggleActions(this)" class="text-slate-500 hover:text-slate-700 focus:outline-none">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg py-1 hidden z-10 border border-slate-200">
                        <a href="{{ route('jadwal-ujian.show', $jadwal) }}" class="block px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 hover:text-blue-800">
                            <i class="fas fa-eye mr-2"></i> Lihat
                        </a>
                        <a href="{{ route('jadwal-ujian.edit', $jadwal) }}" class="block px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 hover:text-yellow-800">
                            <i class="fas fa-edit mr-2"></i> Edit
                        </a>
                        <button type="button" onclick="confirmDelete('del-{{ $jadwal->id }}')" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-800">
                            <i class="fas fa-trash mr-2"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Belum ada jadwal ujian</p>
            <a href="{{ route('jadwal-ujian.create') }}" class="mt-4 inline-block px-6 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                Tambah Jadwal Pertama
            </a>
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $jadwals->links() }}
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