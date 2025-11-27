<div id="sidebar" class="fixed left-0 top-0 h-full w-72 bg-white border-r border-gray-200 shadow-xl z-50">
    <!-- Header with Logo -->
    <div class="relative p-6 border-b border-gray-100">
        <div class="flex items-center space-x-4">
            <div class="relative w-12 h-12 rounded-xl flex items-center justify-center shadow-sm">
                <img src="{{ Storage::url('logo.png') }}" alt="Logo SMK" class="w-6 h-6 object-contain">
            </div>
            <div class="flex-1">
                <h1 class="text-gray-800 font-bold text-xl tracking-wide">SMK Avicena</h1>
                <p class="text-purple-600 text-xs font-medium">Sistem Penjadwalan Ujian</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="px-4 py-6 overflow-y-auto" style="max-height: calc(100vh - 230px);">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('dashboard') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all duration-300">
                <i class="fas fa-home text-lg"></i>
            </div>
            <span class="ml-3 font-semibold">Dashboard</span>
            @if(request()->routeIs('dashboard'))
                <div class="ml-auto w-2 h-2 bg-purple-500 rounded-full"></div>
            @endif
        </a>

        <!-- Master Data Section -->
        <div class="mt-8 mb-3 px-4">
            <div class="flex items-center space-x-2 text-xs font-bold text-gray-500 uppercase tracking-wider">
                <div class="w-8 h-px bg-gradient-to-r from-transparent to-purple-300"></div>
                <span>Master Data</span>
                <div class="flex-1 h-px bg-gradient-to-r from-purple-300 to-transparent"></div>
            </div>
        </div>

        <!-- Master Data Menu Items -->
        <div class="space-y-1">
            <a href="{{ route('jurusan.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('jurusan.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('jurusan.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-building"></i>
                </div>
                <span class="ml-3 font-medium">Jurusan</span>
            </a>

            <a href="{{ route('kelas.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('kelas.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('kelas.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-users"></i>
                </div>
                <span class="ml-3 font-medium">Kelas</span>
            </a>

            <a href="{{ route('mata-pelajaran.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('mata-pelajaran.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('mata-pelajaran.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-book"></i>
                </div>
                <span class="ml-3 font-medium">Mata Pelajaran</span>
            </a>

<!--             <a href="{{ route('siswa.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('siswa.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('siswa.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <span class="ml-3 font-medium">Siswa</span>
            </a> -->

            <a href="{{ route('guru.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('guru.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('guru.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <span class="ml-3 font-medium">Guru</span>
            </a>

            <a href="{{ route('ruangan.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('ruangan.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('ruangan.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-door-open"></i>
                </div>
                <span class="ml-3 font-medium">Ruangan</span>
            </a>
        </div>

        <!-- Penjadwalan Section -->
        <div class="mt-8 mb-3 px-4">
            <div class="flex items-center space-x-2 text-xs font-bold text-gray-500 uppercase tracking-wider">
                <div class="w-8 h-px bg-gradient-to-r from-transparent to-pink-300"></div>
                <span>Penjadwalan</span>
                <div class="flex-1 h-px bg-gradient-to-r from-pink-300 to-transparent"></div>
            </div>
        </div>

        <div class="space-y-1">
            <a href="{{ route('generate-jadwal.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('generate-jadwal.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('generate-jadwal.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-magic"></i>
                </div>
                <span class="ml-3 font-medium">Generate Jadwal</span>
                <span class="ml-auto px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Auto</span>
            </a>

            <a href="{{ route('jadwal-ujian.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('jadwal-ujian.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg {{ request()->routeIs('jadwal-ujian.*') ? 'bg-white text-purple-600 shadow-sm' : 'text-gray-500 group-hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <span class="ml-3 font-medium">Jadwal Ujian</span>
            </a>
        </div>
    </nav>

    <!-- User Profile Section -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-100 bg-gray-50">
        <div class="flex items-center space-x-3 px-3 py-3 rounded-xl bg-white border hover:bg-purple-50 transition-all duration-300">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center text-white">
                <i class="fas fa-user text-sm"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-sm text-gray-800 truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                <p class="text-xs text-gray-500">Administrator</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all" title="Logout">
                    <i class="fas fa-sign-out-alt text-sm"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Scrollbar halus untuk sidebar putih */
    #sidebar nav::-webkit-scrollbar {
        width: 6px;
    }
    #sidebar nav::-webkit-scrollbar-track {
        background: #f9fafb;
        border-radius: 10px;
    }
    #sidebar nav::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 10px;
    }
    #sidebar nav::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }
</style>