@extends('layouts.app')

@section('title', 'Jadwal Ujian')
@section('page-title', 'Jadwal Ujian')
@section('page-subtitle', 'Kelola jadwal ujian SMK Avicena')

@section('content')
<div class="animate-fade-in">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Daftar Jadwal Ujian</h3>
            <div class="flex space-x-3">
                <a href="{{ route('jadwal-ujian.create') }}" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Jadwal
                </a>
            </div>
        </div>

        <!-- Filter -->
        <!-- <form method="GET" action="{{ route('jadwal-ujian.index') }}" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <select name="jenis_ujian" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Semua Jenis Ujian</option>
                    <option value="UTS" {{ request('jenis_ujian') == 'UTS' ? 'selected' : '' }}>UTS</option>
                    <option value="UAS" {{ request('jenis_ujian') == 'UAS' ? 'selected' : '' }}>UAS</option>
                    <option value="Ulangan Harian" {{ request('jenis_ujian') == 'Ulangan Harian' ? 'selected' : '' }}>Ulangan Harian</option>
                    <option value="Try Out" {{ request('jenis_ujian') == 'Try Out' ? 'selected' : '' }}>Try Out</option>
                </select>
                
                <select name="kelas_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Semua Kelas</option>
                    @foreach(\App\Models\Kelas::all() as $kls)
                    <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                        {{ $kls->nama_kelas }}
                    </option>
                    @endforeach
                </select>
                
                <input type="date" name="tanggal_ujian" value="{{ request('tanggal_ujian') }}" 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                
                <button type="submit" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                
                <a href="{{ route('jadwal-ujian.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center">
                    <i class="fas fa-redo mr-2"></i>Reset
                </a>
            </div>
        </form> -->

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
                                {{ $jadwal->jenis_ujian == 'Ulangan Harian' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $jadwal->jenis_ujian == 'Try Out' ? 'bg-purple-100 text-purple-700' : '' }}">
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
                                <span>{{ $jadwal->ruangan->nama_ruangan }}</span>
                            </div>
                        </div>
                        
                        @if($jadwal->keterangan)
                        <div class="mt-2 text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            {{ $jadwal->keterangan }}
                        </div>
                        @endif
                    </div>
                    
                    <td class="px-6 py-4 relative">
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
                    </td>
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

        <!-- Pagination -->
        <div class="mt-6">
            {{ $jadwals->links() }}
        </div>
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