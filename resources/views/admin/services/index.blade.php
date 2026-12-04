<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket Jasa — SoundCraft Studio</title>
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
                    <a href="{{ route('home') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Web Utama</a>
                </div>
            </div>

            <div class="flex items-center space-x-4 text-sm">
                <x-notification-bell />
                <span class="hidden lg:inline text-stone-600 font-medium">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="border-l border-stone-200 pl-4">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="w-full px-4 sm:px-8 py-10 space-y-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Studio Services</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-0.5">Daftar Paket Jasa Studio</h1>
            </div>
            <a href="{{ route('admin.services.create') }}"
               class="inline-flex items-center justify-center bg-stone-900 hover:bg-stone-800 text-white px-6 py-3 rounded-full text-xs font-semibold shadow-sm transition">
                + Tambah Paket Jasa
            </a>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAF8F6] border-b border-stone-200/80 text-stone-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="p-4 font-semibold">Kategori</th>
                            <th class="p-4 font-semibold">Nama Layanan</th>
                            <th class="p-4 font-semibold">Harga</th>
                            <th class="p-4 font-semibold">Estimasi & Revisi</th>
                            <th class="p-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($services as $service)
                            <tr class="hover:bg-[#FAF8F6]/70 transition">
                                <td class="p-4">
                                    <span class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200/70 px-3 py-1 rounded-full">
                                        {{ $service->category->name }}
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-stone-900">{{ $service->title }}</td>
                                <td class="p-4 font-bold text-emerald-700">Rp {{ number_format($service->base_price, 0, ',', '.') }}</td>
                                <td class="p-4 text-stone-600">{{ $service->estimated_days }} Hari ({{ $service->max_revisions }}x Revisi)</td>
                                <td class="p-4 text-right">
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-700 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-10 text-center text-stone-400">Belum ada paket jasa yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>