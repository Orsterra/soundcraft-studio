<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket Jasa — SoundCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FAF8F6] text-stone-900 min-h-screen antialiased">

    <!-- Navbar Admin -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-stone-200/80 sticky top-0 z-30">
        <div class="w-full px-4 sm:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 text-lg font-bold text-stone-900 tracking-tight">
                    <span class="w-8 h-8 rounded-xl bg-amber-900 text-white flex items-center justify-center text-sm shadow-sm">🎛️</span>
                    <span>SoundCraft</span>
                    <span class="hidden sm:inline-block text-[11px] font-semibold text-amber-900 bg-amber-50 border border-amber-200/80 px-2.5 py-0.5 rounded-full">Admin</span>
                </a>
                <div class="hidden md:flex items-center space-x-6 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Statistik</a>
                    <a href="{{ route('admin.orders.index') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Pesanan Masuk</a>
                    <a href="{{ route('admin.services.index') }}" class="text-stone-900 font-semibold border-b-2 border-amber-800 pb-1">Kelola Paket Jasa</a>
                    <a href="{{ route('admin.reports.index') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Laporan</a>
                </div>
            </div>

            <div class="flex items-center space-x-4 text-sm">
                <x-notification-bell />
                <form method="POST" action="{{ route('logout') }}" class="border-l border-stone-200 pl-4">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-3xl mx-auto py-10 px-4 sm:px-6 space-y-6">
        <a href="{{ route('admin.services.index') }}" class="inline-block text-sm font-semibold text-stone-600 hover:text-stone-900 transition">
            ← Kembali ke Daftar Paket Jasa
        </a>

        <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-stone-900 mb-1">Tambah Paket Jasa Baru</h1>
            <p class="text-xs text-stone-400 mb-6">Lengkapi detail paket layanan produksi audio untuk ditampilkan di katalog studio.</p>

            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-stone-700 mb-2">Kategori Layanan</label>
                    <select id="category_id" name="category_id" required
                            class="w-full h-11 bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 text-sm text-stone-800 focus:bg-white focus:border-amber-800 focus:outline-none">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="title" class="block text-xs font-semibold text-stone-700 mb-2">Nama Paket Jasa</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Custom Lo-Fi / Chillhop Beat Exclusive"
                           class="w-full h-11 bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:outline-none">
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-stone-700 mb-2">Deskripsi Layanan</label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="Jelaskan fasilitas yang didapat klien (format WAV, stems, mastering LUFS, dll)..."
                              class="w-full bg-[#FAF8F6] border border-stone-200 rounded-2xl p-4 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label for="base_price" class="block text-xs font-semibold text-stone-700 mb-2">Harga (Rp)</label>
                        <input id="base_price" type="number" name="base_price" value="{{ old('base_price') }}" required min="0"
                               placeholder="500000"
                               class="w-full h-11 bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 text-sm text-stone-900 focus:bg-white focus:border-amber-800 focus:outline-none">
                    </div>
                    <div>
                        <label for="estimated_days" class="block text-xs font-semibold text-stone-700 mb-2">Estimasi (Hari)</label>
                        <input id="estimated_days" type="number" name="estimated_days" value="{{ old('estimated_days', 3) }}" required min="1"
                               class="w-full h-11 bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 text-sm text-stone-900 focus:bg-white focus:border-amber-800 focus:outline-none">
                    </div>
                    <div>
                        <label for="max_revisions" class="block text-xs font-semibold text-stone-700 mb-2">Maksimal Revisi</label>
                        <input id="max_revisions" type="number" name="max_revisions" value="{{ old('max_revisions', 2) }}" required min="0"
                               class="w-full h-11 bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 text-sm text-stone-900 focus:bg-white focus:border-amber-800 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="sample_audio" class="block text-xs font-semibold text-stone-700 mb-2">
                        Sample Audio Portofolio (MP3 / WAV) <span class="text-stone-400 font-normal">(Opsional)</span>
                    </label>
                    <input id="sample_audio" type="file" name="sample_audio" accept=".mp3,.wav"
                           class="w-full bg-[#FAF8F6] border border-stone-200 rounded-xl px-3 py-2 text-sm text-stone-600 file:mr-3 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full h-12 bg-stone-900 hover:bg-stone-800 text-white rounded-full text-sm font-semibold shadow-sm transition">
                        Simpan Paket Jasa
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>