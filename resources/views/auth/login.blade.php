<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem Ujian SMK Avicena</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }
        .input-field {
            padding-left: 2.75rem; /* 44px */
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm animate-fade-in">
        <!-- Header Logo -->
        <div class="text-center mb-6">
            <div class="relative inline-flex items-center justify-center w-16 h-16 rounded-2xl shadow-lg">
                <img 
                    src="{{ Storage::url('logo.png') }}" 
                    alt="Logo SMK Avicena" 
                    class="w-10 h-10 object-contain"
                >
            </div>
            <h1 class="text-xl font-bold text-gray-800 mt-4">Sistem Penjadwalan Ujian</h1>
            <p class="text-sm text-gray-500">SMK Avicena</p>
        </div>

        <!-- Form Login -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="p-6">
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded-lg border border-red-200 text-sm">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <div class="relative">
                            <i class="fas fa-envelope input-icon text-gray-400"></i>
                            <input
                                type="email"
                                name="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="admin@avicena.sch.id"
                                class="w-full px-4 py-2.5 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 input-field"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-5 relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock input-icon text-gray-400"></i>
                            <input
                                type="password"
                                name="password"
                                required
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 input-field"
                            >
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold py-2.5 rounded-lg shadow-sm hover:shadow transition duration-300"
                    >
                        <i class="fas fa-arrow-right mr-2"></i> Masuk
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-3 text-center border-t border-gray-100">
                <p class="text-xs text-gray-500">
                    &copy; {{ date('Y') }} SMK Avicena
                </p>
            </div>
        </div>
    </div>
</body>
</html>