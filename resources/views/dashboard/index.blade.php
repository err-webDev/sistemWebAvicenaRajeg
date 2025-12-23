@extends('layouts.app')

@section('title', 'Dashboard - Sistem Ujian SMK Avicena')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-end bg-white px-4 py-3 rounded-xl border border-gray-200 shadow-sm">
        <div class="flex items-center gap-4 text-sm">
            <div class="flex items-center gap-2 text-gray-500">
                <i class="far fa-calendar-alt"></i>
                <span>{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
            <div class="flex items-center gap-2 font-mono font-bold text-gray-800 bg-gray-100 px-3 py-1 rounded-lg">
                <i class="far fa-clock text-gray-400"></i>
                <span id="live-clock">{{ now()->format('H:i:s') }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $stats = [
                ['label' => 'Total Guru', 'value' => $data['total_guru'], 'icon' => 'chalkboard-teacher', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50'],
                ['label' => 'Jadwal Hari Ini', 'value' => $data['jadwal_hari_ini'], 'icon' => 'calendar-day', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50'],
                ['label' => 'Jadwal Mendatang', 'value' => $data['jadwal_mendatang'], 'icon' => 'calendar-plus', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
                ['label' => 'Total Ruangan', 'value' => $data['total_ruangan'], 'icon' => 'door-open', 'color' => 'text-orange-600', 'bg' => 'bg-orange-50'],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
                <div>
                    <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wider group-hover:text-purple-600 transition-colors">{{ $stat['label'] }}</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stat['value'] }}</h3>
                </div>
                <div class="w-10 h-10 {{ $stat['bg'] }} rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-{{ $stat['icon'] }} {{ $stat['color'] }} text-lg"></i>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 h-full">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm h-full flex flex-col overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                        <i class="fas fa-list-ul text-gray-400"></i> Preview Jadwal Terdekat
                    </h3>
                    <a href="{{ route('jadwal-ujian.index') }}" class="text-xs font-bold text-purple-600 hover:text-purple-800 flex items-center gap-1 transition-colors">
                        LIHAT SEMUA <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-5 py-3 font-semibold w-1/3">Mata Pelajaran</th>
                                <th class="px-5 py-3 font-semibold">Kelas</th>
                                <th class="px-5 py-3 font-semibold">Waktu</th>
                                <th class="px-5 py-3 font-semibold text-center">Ruang</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($jadwal_terbaru ?? [] as $jadwal)
                            <tr class="hover:bg-purple-50/30 transition-colors">
                                <td class="px-5 py-3">
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-gray-900">{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</span>
                                        <span class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                            <i class="fas fa-user-tie text-[10px]"></i> {{ $jadwal->guru->nama_guru ?? $jadwal->guru->nama_lengkap ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-gray-600 font-medium">{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-col">
                                        <span class="text-gray-900 font-medium">
                                            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                        </span>
                                        <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wide mt-0.5">
                                            {{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->locale('id')->isoFormat('dddd, D MMM') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <span class="inline-block bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-bold border border-gray-200">
                                        {{ $jadwal->ruangan->kode_ruangan ?? 'R.?' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-50">
                                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                            <i class="far fa-calendar-times text-xl text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-500 text-sm font-medium">Belum ada jadwal yang digenerate.</p>
                                        <a href="{{ route('generate-jadwal.index') }}" class="mt-2 text-purple-600 hover:underline text-xs font-bold">
                                            Buat Jadwal Baru &rarr;
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="h-full">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm h-full flex flex-col">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                        <i class="fas fa-print text-gray-400"></i> Pusat Distribusi
                    </h3>
                </div>

                <div class="p-5 flex-1 flex flex-col gap-3">
                    <p class="text-xs text-gray-400 mb-2">Pilih format dokumen untuk diunduh:</p>

                    <a href="{{ route('jadwal-ujian.index', ['export' => 'guru']) }}" target="_blank"
                       class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-purple-400 hover:bg-purple-50 transition-all group bg-white">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-lg mr-3 group-hover:bg-purple-600 group-hover:text-white transition-colors shadow-sm">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 text-sm group-hover:text-purple-700">Jadwal Pengawas</h4>
                            <p class="text-[10px] text-gray-500">Per Guru</p>
                        </div>
                        <i class="fas fa-download text-gray-300 group-hover:text-purple-500 text-sm"></i>
                    </a>

                    <a href="{{ route('jadwal-ujian.index', ['export' => 'kelas']) }}" target="_blank"
                       class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-blue-400 hover:bg-blue-50 transition-all group bg-white">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-lg mr-3 group-hover:bg-blue-600 group-hover:text-white transition-colors shadow-sm">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 text-sm group-hover:text-blue-700">Jadwal Kelas</h4>
                            <p class="text-[10px] text-gray-500">Per Kelas</p>
                        </div>
                        <i class="fas fa-download text-gray-300 group-hover:text-blue-500 text-sm"></i>
                    </a>

                    <a href="{{ route('jadwal-ujian.index', ['export' => 'absensi']) }}" target="_blank"
                       class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-gray-400 hover:bg-gray-50 transition-all group bg-white">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center text-lg mr-3 group-hover:bg-gray-700 group-hover:text-white transition-colors shadow-sm">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 text-sm">Rekapitulasi</h4>
                            <p class="text-[10px] text-gray-500">Full / Absensi</p>
                        </div>
                        <i class="fas fa-print text-gray-300 group-hover:text-gray-600 text-sm"></i>
                    </a>
                </div>
                
            </div>
        </div>

    </div>
</div>

<script>
function updateClock() {
    const now = new Date();
    const time = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}:${String(now.getSeconds()).padStart(2, '0')}`;
    document.getElementById('live-clock').textContent = time;
}
setInterval(updateClock, 1000);
updateClock();
</script>
@endsection