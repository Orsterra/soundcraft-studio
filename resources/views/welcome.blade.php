<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoundCraft — Custom Beat, Mixing & Sound Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FAF8F6] text-stone-900 antialiased">

    <!-- Wrapper Hero + Floating Pill Search (Hampir Full Width) -->
    <div class="w-full px-4 sm:px-8 pt-4 sm:pt-6">
        <!-- Hero Banner Rounded Besar (Warm Amber Studio Aesthetic) -->
        <div class="relative rounded-[2rem] overflow-hidden bg-gradient-to-br from-amber-950 via-stone-900 to-amber-900 min-h-[500px] sm:min-h-[560px] flex flex-col justify-between shadow-sm">
            <!-- Background Photo + Warm Overlay -->
            <img src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1800&q=80"
                 alt="Music Production Studio"
                 class="absolute inset-0 w-full h-full object-cover object-center opacity-55 mix-blend-luminosity scale-105 blur-[1px]">
            <div class="absolute inset-0 bg-gradient-to-b from-amber-950/60 via-amber-900/45 to-stone-950/80"></div>

            <!-- Navbar Terintegrasi di Dalam Hero -->
            <nav class="relative z-20 px-6 sm:px-12 py-6 flex items-center justify-between text-white">
                <!-- Brand Kiri -->
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight flex items-center gap-2">
                    <span>SoundCraft</span>
                </a>

                <!-- Menu Tengah -->
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-white/85">
                    <a href="#services" class="hover:text-white transition">Layanan</a>
                    <a href="#how-it-works" class="hover:text-white transition">Cara Kerja</a>
                    <a href="#why-us" class="hover:text-white transition">Keunggulan</a>
                    <a href="#faq" class="hover:text-white transition">FAQ</a>
                </div>

                <!-- Tombol Aksi Kanan -->
                <div class="flex items-center space-x-3">
                    @auth
                        <x-notification-bell />
                        <a href="{{ route('dashboard') }}"
                           class="bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 text-white text-sm font-medium px-5 py-2.5 rounded-full transition">
                            Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-white/90 hover:text-white px-3 py-2 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 text-white text-sm font-medium px-5 py-2.5 rounded-full transition">
                            Sign Up
                        </a>
                    @endauth
                </div>
            </nav>

            <!-- Headline Besar di Tengah Hero -->
            <div class="relative z-10 text-center px-6 my-auto pb-16">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-normal text-white tracking-tight leading-tight">
                    Craft the sound. You hear inside.
                </h1>
                <p class="text-white/75 text-sm sm:text-base max-w-2xl mx-auto mt-4 font-normal">
                    Custom beat eksklusif, mixing & mastering siap rilis digital, hingga sound design orisinal langsung bersama produser studio.
                </p>
            </div>
        </div>

        <!-- Floating Pill Search & Filter Bar (Menumpuk di Garis Bawah Hero) -->
        <div class="relative z-20 max-w-5xl mx-auto -mt-10 sm:-mt-11 px-2 sm:px-4">
            <form method="GET" action="{{ route('home') }}#services"
                  class="bg-white rounded-3xl md:rounded-full shadow-[0_20px_50px_rgba(28,25,23,0.08)] border border-stone-200/80 p-3 md:p-2 md:pl-7 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 md:gap-0">

                <!-- Kolom 1: Kategori Jasa -->
                <div class="flex-1 px-3 py-1 md:border-r border-stone-200">
                    <label for="category" class="block text-[11px] font-medium text-stone-400">Kategori Jasa</label>
                    <select id="category" name="category"
                            class="w-full bg-transparent text-sm font-semibold text-stone-800 focus:outline-none cursor-pointer mt-0.5">
                        <option value="">Semua Layanan</option>
                        @foreach($allCategories as $cat)
                            <option value="{{ $cat->slug }}" {{ $selectedCategory === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Kolom 2: Kata Kunci / Genre -->
                <div class="flex-1 px-3 py-1 md:border-r border-stone-200">
                    <label for="search" class="block text-[11px] font-medium text-stone-400">Genre / Kebutuhan</label>
                    <input id="search" type="text" name="search" value="{{ $search }}"
                           placeholder="Misal: Hip-Hop, Spotify, Foley"
                           class="w-full bg-transparent text-sm font-semibold text-stone-800 placeholder-stone-400 focus:outline-none mt-0.5">
                </div>

                <!-- Kolom 3: Estimasi Budget -->
                <div class="flex-1 px-3 py-1">
                    <label for="max_price" class="block text-[11px] font-medium text-stone-400">Budget Maksimal</label>
                    <select id="max_price" name="max_price"
                            class="w-full bg-transparent text-sm font-semibold text-stone-800 focus:outline-none cursor-pointer mt-0.5">
                        <option value="">Semua Budget</option>
                        <option value="300000" {{ $maxPrice == '300000' ? 'selected' : '' }}>Maks Rp 300.000</option>
                        <option value="500000" {{ $maxPrice == '500000' ? 'selected' : '' }}>Maks Rp 500.000</option>
                        <option value="1000000" {{ $maxPrice == '1000000' ? 'selected' : '' }}>Maks Rp 1.000.000</option>
                    </select>
                </div>

                <!-- Tombol Bulat Gelap di Ujung Kanan -->
                <div class="flex items-center justify-end gap-2 px-2 md:px-0">
                    @if($selectedCategory || $search || $maxPrice)
                        <a href="{{ route('home') }}" class="text-xs font-medium text-stone-400 hover:text-stone-700 px-2">
                            Reset
                        </a>
                    @endif
                    <button type="submit" aria-label="Cari Layanan"
                            class="w-full md:w-12 h-12 rounded-2xl md:rounded-full bg-stone-900 hover:bg-stone-800 text-white flex items-center justify-center transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Katalog Layanan Produksi Musik (Semua Kartu Sejajar dalam 1 Grid) -->
    <main id="services" class="w-full px-4 sm:px-8 pt-16 pb-14 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-stone-200 pb-6">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Katalog Studio</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-1">Pilih Paket Produksi Audio</h2>
            </div>

            <!-- Quick Filter Pills -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}#services"
                   class="px-4 py-2 rounded-full text-xs font-semibold transition {{ !$selectedCategory ? 'bg-stone-900 text-white' : 'bg-white border border-stone-200 text-stone-600 hover:border-stone-400' }}">
                    Semua
                </a>
                @foreach($allCategories as $cat)
                    <a href="{{ route('home', ['category' => $cat->slug]) }}#services"
                       class="px-4 py-2 rounded-full text-xs font-semibold transition {{ $selectedCategory === $cat->slug ? 'bg-stone-900 text-white' : 'bg-white border border-stone-200 text-stone-600 hover:border-stone-400' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        @if($categories->isNotEmpty())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($categories as $category)
                    @foreach($category->services as $service)
                        <div class="bg-white border border-stone-200/90 rounded-2xl p-6 flex flex-col justify-between hover:shadow-md transition">
                            <div>
                                <!-- Badge Kategori + Estimasi & Kuota Revisi -->
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-800 bg-amber-50 border border-amber-200/70 px-3 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                        {{ $category->name }}
                                    </span>
                                    <div class="flex items-center gap-3 text-[11px] text-stone-400">
                                        <span>⏱️ {{ $service->estimated_days }} Hari</span>
                                        <span>🔄 {{ $service->max_revisions }}x Revisi</span>
                                    </div>
                                </div>

                                <h3 class="text-lg font-bold text-stone-900 mb-2 leading-snug">{{ $service->title }}</h3>
                                <p class="text-stone-500 text-sm leading-relaxed mb-5">{{ $service->description }}</p>

                                @if($service->sample_audio_path)
                                    <div class="mb-5 bg-stone-50 border border-stone-200/70 rounded-xl p-3">
                                        <p class="text-[11px] font-semibold text-stone-500 mb-1.5">Preview Portofolio Audio:</p>
                                        <audio controls class="w-full h-8">
                                            <source src="{{ asset('storage/' . $service->sample_audio_path) }}" type="audio/mpeg">
                                        </audio>
                                    </div>
                                @endif
                            </div>

                            <div class="border-t border-stone-100 pt-4 mt-2 flex items-center justify-between">
                                <div>
                                    <span class="block text-[11px] text-stone-400">Mulai dari</span>
                                    <span class="text-lg font-bold text-stone-900">Rp {{ number_format($service->base_price, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('services.show', $service) }}"
                                   class="bg-stone-900 hover:bg-stone-800 text-white px-5 py-2.5 rounded-full text-xs font-semibold transition">
                                    Pesan Jasa →
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        @else
            <div class="bg-white border border-stone-200 rounded-2xl p-12 text-center">
                <p class="text-stone-500 text-sm mb-3">Tidak ada paket layanan yang sesuai dengan filter pencarianmu.</p>
                <a href="{{ route('home') }}#services" class="text-xs font-bold text-amber-700 hover:underline">Tampilkan semua paket layanan</a>
            </div>
        @endif
    </main>

    <!-- Section Cara Kerja (Hampir Full Width Sejajar Hero) -->
    <section id="how-it-works" class="w-full px-4 sm:px-8 py-16 border-t border-stone-200/80">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Alur Produksi</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-1">Cara Kerja Pemesanan</h2>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white border border-stone-200/80 rounded-2xl p-6">
                <span class="w-8 h-8 rounded-full bg-stone-900 text-white text-xs font-bold flex items-center justify-center mb-4">1</span>
                <h3 class="font-bold text-stone-900 mb-1">Pilih Paket & Brief</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Tentukan layanan, tuliskan referensi genre/BPM, dan unggah file mentahan jika ada.</p>
            </div>
            <div class="bg-white border border-stone-200/80 rounded-2xl p-6">
                <span class="w-8 h-8 rounded-full bg-stone-900 text-white text-xs font-bold flex items-center justify-center mb-4">2</span>
                <h3 class="font-bold text-stone-900 mb-1">Konfirmasi Pembayaran</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Unggah bukti transfer agar produser segera memverifikasi dan memulai pengerjaan.</p>
            </div>
            <div class="bg-white border border-stone-200/80 rounded-2xl p-6">
                <span class="w-8 h-8 rounded-full bg-stone-900 text-white text-xs font-bold flex items-center justify-center mb-4">3</span>
                <h3 class="font-bold text-stone-900 mb-1">Preview & Revisi</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Dengarkan hasil draft langsung di browser dan ajukan revisi bila ada bagian yang perlu disesuaikan.</p>
            </div>
            <div class="bg-white border border-stone-200/80 rounded-2xl p-6">
                <span class="w-8 h-8 rounded-full bg-stone-900 text-white text-xs font-bold flex items-center justify-center mb-4">4</span>
                <h3 class="font-bold text-stone-900 mb-1">ACC & Unduh Master</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Setujui hasil akhir, unduh file master WAV/Stems kualitas penuh, dan cetak invoice resmi.</p>
            </div>
        </div>
    </section>

    <!-- Section Keunggulan & FAQ Singkat (Hampir Full Width Sejajar Hero) -->
    <section id="why-us" class="w-full px-4 sm:px-8 pb-20">
        <div id="faq" class="bg-white border border-stone-200/90 rounded-3xl p-8 sm:p-12 grid md:grid-cols-2 gap-10">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Keunggulan Studio</span>
                <h2 class="text-2xl font-bold text-stone-900 mt-1 mb-3">Produksi Transparan & Terukur</h2>
                <p class="text-sm text-stone-500 leading-relaxed">
                    Setiap progres pengerjaan, riwayat revisi versi audio, notifikasi dua arah, hingga invoice tagihan tercatat otomatis dalam satu dashboard klien.
                </p>
            </div>
            <div class="space-y-4">
                <div class="border-b border-stone-100 pb-3">
                    <h3 class="text-sm font-bold text-stone-900">Format file apa saja yang didapatkan?</h3>
                    <p class="text-xs text-stone-500 mt-1">Klien akan menerima preview MP3 selama proses revisi serta file master WAV 24-bit atau arsip ZIP Stems setelah proyek disetujui.</p>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Apakah pesanan bisa dibatalkan?</h3>
                    <p class="text-xs text-stone-500 mt-1">Pesanan dapat dibatalkan kapan saja selama pembayaran belum diverifikasi oleh pihak studio.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-stone-200 py-8 text-center text-xs text-stone-400">
        © {{ date('Y') }} SoundCraft Studio. All rights reserved.
    </footer>

</body>
</html>