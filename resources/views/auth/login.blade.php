<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — SoundCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white text-stone-900 min-h-screen antialiased">

    <div class="min-h-screen grid lg:grid-cols-2 p-3 sm:p-5 gap-4">
        <!-- Panel Kiri: Visual & Pratinjau Studio (Split Screen) -->
        <div class="hidden lg:flex flex-col justify-between rounded-[2rem] bg-gradient-to-b from-[#FAF6F2] via-[#F3EAE1] to-[#E9D8C8] p-10 xl:p-14 overflow-hidden relative">
            <!-- Tiga Titik Indikator Pojok Kanan Atas -->
            <div class="flex justify-end items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-800"></span>
                <span class="w-2 h-2 rounded-full bg-stone-400/50"></span>
                <span class="w-2 h-2 rounded-full bg-stone-400/50"></span>
            </div>

            <!-- Headline Besar -->
            <div class="mt-4 mb-10">
                <h2 class="text-5xl xl:text-[54px] font-bold text-amber-900 tracking-tight leading-[1.1]">
                    Craft
                </h2>
                <p class="text-3xl xl:text-4xl font-normal text-stone-700 tracking-tight mt-1">
                    your signature sound
                </p>
            </div>

            <!-- Kartu Pratinjau UI Studio (Miring Halus Seperti Referensi) -->
            <div class="relative mt-auto -mb-16 -mr-12 transform -rotate-2 transition duration-500">
                <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-[0_25px_60px_rgba(28,25,23,0.12)] border border-stone-200/80 p-6 space-y-5">
                    <!-- Header Mini Card -->
                    <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-3 h-3 rounded-full bg-amber-600"></span>
                            <span class="text-xs font-bold text-stone-800">Studio Production Workspace</span>
                        </div>
                        <span class="text-[11px] font-semibold bg-stone-900 text-white px-3 py-1 rounded-full">
                            24-Bit WAV
                        </span>
                    </div>

                    <!-- Dua Kartu Statistik Mini -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-[#FAF8F6] border border-stone-200/70 rounded-2xl p-4">
                            <p class="text-[11px] text-stone-400 font-medium">Status Proyek</p>
                            <p class="text-lg font-bold text-stone-900 mt-1">In Progress</p>
                            <span class="inline-block mt-2 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                                ✓ Verified Payment
                            </span>
                        </div>
                        <div class="bg-gradient-to-br from-amber-50 to-orange-50/60 border border-amber-200/60 rounded-2xl p-4">
                            <p class="text-[11px] text-amber-800/70 font-medium">Revisi Tersedia</p>
                            <p class="text-lg font-bold text-amber-950 mt-1">3x Revisi</p>
                            <span class="inline-block mt-2 text-[11px] font-semibold bg-stone-900 text-white px-2.5 py-0.5 rounded-full">
                                Preview Audio ›
                            </span>
                        </div>
                    </div>

                    <!-- Simulasi Gelombang Audio -->
                    <div class="bg-[#FAF8F6] border border-stone-200/70 rounded-2xl p-4">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-semibold text-stone-700">Master_Beat_90BPM.wav</span>
                            <span class="text-xs font-bold text-amber-800">Rp 500.000</span>
                        </div>
                        <div class="flex items-end gap-1.5 h-10">
                            <span class="flex-1 bg-amber-800/30 rounded-full h-4"></span>
                            <span class="flex-1 bg-amber-800/60 rounded-full h-7"></span>
                            <span class="flex-1 bg-amber-800 rounded-full h-9"></span>
                            <span class="flex-1 bg-amber-800/80 rounded-full h-6"></span>
                            <span class="flex-1 bg-amber-800 rounded-full h-10"></span>
                            <span class="flex-1 bg-amber-800/70 rounded-full h-5"></span>
                            <span class="flex-1 bg-amber-800/90 rounded-full h-8"></span>
                            <span class="flex-1 bg-stone-300 rounded-full h-6"></span>
                            <span class="flex-1 bg-stone-300 rounded-full h-4"></span>
                            <span class="flex-1 bg-stone-300 rounded-full h-7"></span>
                            <span class="flex-1 bg-stone-300 rounded-full h-5"></span>
                            <span class="flex-1 bg-stone-300 rounded-full h-3"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Form Sign In -->
        <div class="flex flex-col justify-center px-6 sm:px-12 lg:px-16 py-10">
            <div class="w-full max-w-md mx-auto">
                <!-- Brand Logo di Tengah Atas -->
                <div class="flex justify-center mb-10">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-xl font-bold text-stone-900 tracking-tight">
                        <span class="w-9 h-9 rounded-xl bg-amber-900 text-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z" />
                            </svg>
                        </span>
                        <span>SoundCraft</span>
                    </a>
                </div>

                <!-- Judul Form -->
                <div class="mb-7">
                    <h1 class="text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">Sign In</h1>
                    <p class="text-sm text-stone-400 mt-1">Silakan masuk untuk melanjutkan proyek musikmu</p>
                </div>

                <!-- Pesan Status Session (jika ada) -->
                @if (session('status'))
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-stone-700 mb-2">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               placeholder="nama@email.com"
                               class="w-full h-12 px-4 rounded-xl bg-[#FAF8F6] border border-stone-200/80 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:ring-2 focus:ring-amber-800/15 focus:outline-none transition">
                        @error('email')
                            <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input Password + Ikon Mata -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-semibold text-stone-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-stone-400 hover:text-amber-800 transition">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full h-12 pl-4 pr-11 rounded-xl bg-[#FAF8F6] border border-stone-200/80 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:ring-2 focus:ring-amber-800/15 focus:outline-none transition">
                            <button type="button" onclick="togglePassword('password')" aria-label="Tampilkan Password"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="w-4 h-4 rounded border-stone-300 text-amber-800 focus:ring-amber-800">
                        <label for="remember_me" class="ml-2 text-xs text-stone-500">Ingat sesi saya</label>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit"
                            class="w-full h-12 bg-amber-900 hover:bg-stone-900 text-white text-sm font-semibold rounded-xl shadow-sm transition cursor-pointer">
                        Login
                    </button>
                </form>

                <!-- Link ke Register -->
                <p class="text-center text-xs text-stone-500 mt-7">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-amber-800 hover:text-amber-950 hover:underline ml-1">
                        Daftar Sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>