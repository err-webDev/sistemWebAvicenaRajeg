<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Ujian SMK Avicena')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
        }

        /* Smooth Scrollbar - Versi Profesional Putih */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #ffffff;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
            border: 2px solid #ffffff;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        /* Animation */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-slide-in { animation: slideIn 0.5s ease-out; }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }

        /* Loading Spinner */
        .spinner {
            border: 3px solid rgba(147, 51, 234, 0.1);
            border-top: 3px solid #9333ea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Page transition */
        .page-content {
            animation: slideIn 0.4s ease-out;
        }
        
    </style>

    @stack('styles')
</head>
<body class="min-h-screen">
    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-6 right-6 z-[9999] space-y-3"></div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-[9999] hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-96 max-w-[90%] p-6 transform transition-all animate-fade-in">
            <div class="text-center">
                <div class="mx-auto flex justify-center mb-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-purple-600 text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Data?</h3>
                <p class="text-gray-600 text-sm mb-6">Tindakan ini tidak dapat dibatalkan. Yakin ingin menghapus data ini?</p>
                <div class="flex justify-center space-x-3">
                    <button onclick="closeConfirmModal()" class="px-5 py-2.5 text-gray-700 font-medium rounded-xl hover:bg-gray-100 transition border border-gray-200">
                        Batal
                    </button>
                    <button onclick="submitDeleteForm()" class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-medium rounded-xl hover:opacity-90 transition shadow-lg">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content Area -->
    <div class="ml-72 min-h-screen">
        <!-- Top Navigation Bar -->
        <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-gray-200 shadow-sm">
            <div class="px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-sm text-gray-500 mt-0.5">@yield('page-subtitle', 'Sistem Penjadwalan Ujian')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <div class="text-left">
                                <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                            <!-- <button onclick="toggleUserMenu()" class="flex items-center space-x-3 px-4 py-2.5 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 rounded-xl transition-all duration-300 border border-purple-200/50">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </button> -->
                            <!-- <div id="userMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                                <div class="p-4 bg-gradient-to-r from-purple-50 to-pink-50 border-b">
                                    <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'Admin' }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email ?? 'admin@avicena.sch.id' }}</p>
                                </div>
                                <div class="p-2">
                                    <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-xl transition-colors">
                                        <i class="fas fa-cog text-purple-500 w-5"></i>
                                        <span class="text-sm">Pengaturan</span>
                                    </a>
                                    <hr class="my-2 border-gray-100">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                                            <i class="fas fa-sign-out-alt w-5"></i>
                                            <span class="text-sm font-medium">Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-8 page-content">
            @if(session('success'))
            <div class="mb-6 animate-slide-in">
                <div class="bg-white border-l-4 border-green-500 rounded-xl shadow-lg p-5 flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-green-800 font-bold mb-1">Berhasil!</h4>
                        <p class="text-green-700 text-sm">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-400 hover:text-green-600 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 animate-slide-in">
                <div class="bg-white border-l-4 border-red-500 rounded-xl shadow-lg p-5 flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-circle text-red-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-red-800 font-bold mb-1">Terjadi Kesalahan!</h4>
                        <p class="text-red-700 text-sm">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-400 hover:text-red-600 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 animate-slide-in">
                <div class="bg-white border-l-4 border-red-500 rounded-xl shadow-lg p-5">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-red-800 font-bold mb-2">Periksa Kembali Form Anda</h4>
                            <ul class="space-y-1">
                                @foreach($errors->all() as $error)
                                <li class="text-red-700 text-sm flex items-start">
                                    <i class="fas fa-circle text-xs mt-1.5 mr-2 text-red-400"></i>
                                    <span>{{ $error }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <button onclick="this.parentElement.parentElement.parentElement.remove()" class="text-red-400 hover:text-red-600 transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-8 py-6 border-t border-gray-200 bg-white/50 backdrop-blur-sm">
            <div class="flex items-center justify-between">              
                <div class="text-sm text-gray-500">
                    &copy; {{ date('Y') }} SMK Avicena. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
    
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
            <div class="spinner mx-auto mb-4"></div>
            <p class="text-gray-700 font-semibold">Memproses...</p>
            <p class="text-gray-500 text-sm mt-1">Mohon tunggu sebentar</p>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('userMenu');
            const userButton = event.target.closest('button[onclick="toggleUserMenu()"]');
            if (!userButton && !userMenu?.contains(event.target)) {
                userMenu?.classList.add('hidden');
            }
        });

        // === MODAL KONFIRMASI BARU ===
        let pendingDeleteFormId = null;

        function confirmDelete(formId) {
            pendingDeleteFormId = formId;
            document.getElementById('confirmModal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            pendingDeleteFormId = null;
        }

        function submitDeleteForm() {
            if (pendingDeleteFormId) {
                document.getElementById('loadingOverlay').classList.remove('hidden');
                document.getElementById(pendingDeleteFormId).submit();
            }
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeConfirmModal();
        });

        document.addEventListener('click', (e) => {
            const modal = document.getElementById('confirmModal');
            if (!modal.classList.contains('hidden') && !modal.contains(e.target) && !e.target.closest('[onclick*="confirmDelete"]')) {
                closeConfirmModal();
            }
        });

        window.addEventListener('load', () => {
            document.getElementById('loadingOverlay').classList.add('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>