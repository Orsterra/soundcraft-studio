<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->title }} — SoundCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FAF8F6] text-stone-900 min-h-screen antialiased">

    <!-- Navbar -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-stone-200/80 sticky top-0 z-30">
        <div class="w-full px-4 sm:px-8 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-lg font-bold text-stone-900 tracking-tight">
                <span class="w-8 h-8 rounded-xl bg-amber-900 text-white flex items-center justify-center text-sm shadow-sm">🎛️</span>
                <span>SoundCraft</span>
            </a>

            <div class="flex items-center space-x-4 text-sm">
                @auth
                    <x-notification-bell />
                    <a href="{{ route('dashboard') }}"
                       class="bg-stone-900 hover:bg-stone-800 text-white px-5 py-2 rounded-full text-xs font-semibold transition">
                        Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-stone-600 hover:text-stone-900 font-medium">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="bg-stone-900 hover:bg-stone-800 text-white px-5 py-2 rounded-full text-xs font-semibold transition">
                        Sign Up
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-5xl mx-auto py-10 px-4 sm:px-6 space-y-6">
        <a href="{{ route('home') }}#services" class="inline-block text-sm font-semibold text-stone-600 hover:text-stone-900 transition">
            ← Kembali ke Katalog Layanan
        </a>

        <div class="grid lg:grid-cols-5 gap-6 items-start">
            <!-- Kolom Kiri: Info Paket Jasa (2 Kolom) -->
            <div class="lg:col-span-2 bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-7 shadow-sm space-y-5">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-800 bg-amber-50 border border-amber-200/70 px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                    {{ $service->category->name }}
                </span>

                <h1 class="text-2xl font-bold text-stone-900 leading-snug">{{ $service->title }}</h1>
                <p class="text-sm text-stone-500 leading-relaxed">{{ $service->description }}</p>

                @if($service->sample_audio_path)
                    <div class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-4">
                        <p class="text-xs font-semibold text-stone-600 mb-2">Preview Portofolio Audio:</p>
                        <audio controls class="w-full h-9">
                            <source src="{{ asset('storage/' . $service->sample_audio_path) }}" type="audio/mpeg">
                        </audio>
                    </div>
                @endif

                <div class="border-t border-stone-100 pt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between text-stone-500">
                        <span>Estimasi Pengerjaan</span>
                        <span class="font-semibold text-stone-900">{{ $service->estimated_days }} Hari Kerja</span>
                    </div>
                    <div class="flex justify-between text-stone-500">
                        <span>Kuota Revisi</span>
                        <span class="font-semibold text-stone-900">Maksimal {{ $service->max_revisions }}x</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-stone-100 pt-3 mt-2">
                        <span class="text-stone-500">Total Biaya Paket</span>
                        <span class="text-xl font-bold text-amber-900">Rp {{ number_format($service->base_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Pemesanan (3 Kolom) -->
            <div class="lg:col-span-3 bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm">
                <h2 class="text-xl font-bold text-stone-900 mb-1">Formulir Pemesanan Proyek</h2>
                <p class="text-xs text-stone-400 mb-6">Lengkapi detail konsep musik atau audio yang kamu inginkan untuk dikerjakan produser.</p>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm text-amber-900">
                            Kamu sedang login sebagai <strong>Admin / Produser</strong>. Gunakan akun <strong>Client</strong> untuk membuat pesanan jasa.
                        </div>
                    @else
                        @if($errors->any())
                            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl text-xs">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('client.orders.store', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf

                            <div>
                                <label for="brief_notes" class="block text-xs font-semibold text-stone-700 mb-2">
                                    Brief & Detail Konsep Proyek <span class="text-red-500">*</span>
                                </label>
                                <textarea id="brief_notes" name="brief_notes" rows="4" required
                                          placeholder="Contoh: Beat Lo-Fi Chill 90 BPM dengan nuansa piano hangat, vinyl crackle lembut, dan drum santai..."
                                          class="w-full bg-[#FAF8F6] border border-stone-200 rounded-2xl p-4 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:outline-none transition">{{ old('brief_notes') }}</textarea>
                            </div>

                            <div>
                                <label for="reference_link" class="block text-xs font-semibold text-stone-700 mb-2">
                                    Link Referensi Lagu (YouTube / Spotify / Google Drive) <span class="text-stone-400 font-normal">(Opsional)</span>
                                </label>
                                <input id="reference_link" type="url" name="reference_link" value="{{ old('reference_link') }}"
                                       placeholder="https://..."
                                       class="w-full h-11 bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:outline-none transition">
                            </div>

                            <div>
                                <label for="raw_file" class="block text-xs font-semibold text-stone-700 mb-2">
                                    Upload File Mentahan / Vokal / Demo (MP3, WAV, ZIP, RAR — Maks 20MB) <span class="text-stone-400 font-normal">(Opsional)</span>
                                </label>
                                <input id="raw_file" type="file" name="raw_file" accept=".mp3,.wav,.zip,.rar"
                                       class="w-full bg-[#FAF8F6] border border-stone-200 rounded-xl px-3 py-2 text-sm text-stone-600 file:mr-3 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800">
                            </div>

                            <div class="pt-2">
                                <button type="submit"
                                        class="w-full h-12 bg-stone-900 hover:bg-stone-800 text-white rounded-full text-sm font-semibold shadow-sm transition">
                                    Buat Pesanan Sekarang (Rp {{ number_format($service->base_price, 0, ',', '.') }}) →
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    <div class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-6 text-center space-y-4">
                        <p class="text-sm text-stone-600">Silakan masuk atau buat akun klien terlebih dahulu untuk memesan paket layanan ini.</p>
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('login') }}"
                               class="bg-stone-900 hover:bg-stone-800 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}"
                               class="bg-white hover:bg-stone-100 border border-stone-200 text-stone-800 px-6 py-2.5 rounded-full text-xs font-semibold transition">
                                Sign Up
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </main>

</body>
</html>