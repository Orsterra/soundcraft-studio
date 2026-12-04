<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Statistik — SoundCraft Studio</title>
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
                    <a href="{{ route('admin.dashboard') }}" class="text-stone-900 font-semibold border-b-2 border-amber-800 pb-1">Statistik</a>
                    <a href="{{ route('admin.orders.index') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Pesanan Masuk</a>
                    <a href="{{ route('admin.services.index') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Kelola Paket Jasa</a>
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
    <main class="w-full px-4 sm:px-8 py-10 space-y-8">
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Producer Overview</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-0.5">Dashboard Statistik Studio</h1>
                <p class="text-sm text-stone-500 mt-1">Ringkasan performa pendapatan, proyek produksi audio, dan aktivitas klien.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.orders.index') }}"
                   class="bg-stone-900 hover:bg-stone-800 text-white px-5 py-2.5 rounded-full text-xs font-semibold shadow-sm transition">
                    Kelola Pesanan Masuk →
                </a>
            </div>
        </div>

        <!-- 1. Kartu Ringkasan KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white border border-stone-200/90 rounded-2xl p-6 shadow-sm">
                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Pendapatan Selesai</p>
                <p class="text-2xl font-bold text-emerald-700 mt-2">Rp {{ number_format($completedRevenue, 0, ',', '.') }}</p>
                <p class="text-xs text-stone-500 mt-2">Bulan ini: <span class="font-semibold text-stone-800">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</span></p>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-2xl p-6 shadow-sm">
                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Proyek Sedang Berjalan</p>
                <p class="text-2xl font-bold text-amber-900 mt-2">Rp {{ number_format($activeRevenue, 0, ',', '.') }}</p>
                <p class="text-xs text-stone-500 mt-2">Menunggu bayar: <span class="font-semibold text-amber-700">Rp {{ number_format($pendingRevenue, 0, ',', '.') }}</span></p>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-2xl p-6 shadow-sm">
                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Total Transaksi Order</p>
                <p class="text-2xl font-bold text-stone-900 mt-2">{{ $totalOrders }} <span class="text-sm font-normal text-stone-400">Pesanan</span></p>
                <p class="text-xs text-stone-500 mt-2">Tingkat selesai: <span class="text-emerald-700 font-bold">{{ $completionRate }}%</span> ({{ $completedOrders }} order)</p>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-2xl p-6 shadow-sm">
                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Klien & Layanan</p>
                <p class="text-2xl font-bold text-stone-900 mt-2">{{ $totalClients }} <span class="text-sm font-normal text-stone-400">Klien</span></p>
                <p class="text-xs text-stone-500 mt-2">Tersedia <span class="text-stone-800 font-bold">{{ $totalServices }}</span> paket jasa aktif</p>
            </div>
        </div>

        <!-- 2. Distribusi Status Pesanan & Rekap Bulanan -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Distribusi Status -->
            <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-7 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-5">Distribusi Status Pesanan</h2>
                <div class="space-y-4">
                    @foreach($statusBreakdown as $item)
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-stone-700 font-semibold">{{ $item['label'] }}</span>
                                <span class="text-stone-500">{{ $item['count'] }} order ({{ $item['percentage'] }}%)</span>
                            </div>
                            <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
                                <div class="{{ $item['color'] }} h-2.5 rounded-full transition-all" style="width: {{ $item['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Rekap Bulanan -->
            <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-7 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-5">Rekap Aktivitas Tahun {{ now()->year }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#FAF8F6] border-b border-stone-200/80 text-stone-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-3 font-semibold">Bulan</th>
                                <th class="p-3 font-semibold">Total Order</th>
                                <th class="p-3 font-semibold">Selesai</th>
                                <th class="p-3 font-semibold text-right">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse($monthlyStats as $month)
                                <tr class="hover:bg-[#FAF8F6]/70">
                                    <td class="p-3 font-semibold text-stone-800">{{ $month['month_name'] }}</td>
                                    <td class="p-3 text-stone-600">{{ $month['total_orders'] }}</td>
                                    <td class="p-3 font-semibold text-emerald-700">{{ $month['completed_count'] }}</td>
                                    <td class="p-3 text-right font-bold text-emerald-700">Rp {{ number_format($month['revenue'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-6 text-center text-stone-400 text-xs">Belum ada data transaksi tahun ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 3. Layanan Terlaris & Top Klien -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Layanan Terlaris (2 Kolom) -->
            <div class="lg:col-span-2 bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-7 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-5">Performa Paket Layanan Jasa</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#FAF8F6] border-b border-stone-200/80 text-stone-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-3 font-semibold">Paket Layanan</th>
                                <th class="p-3 font-semibold text-center">Dipesan</th>
                                <th class="p-3 font-semibold text-center">Selesai</th>
                                <th class="p-3 font-semibold text-right">Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach($serviceStats as $service)
                                <tr class="hover:bg-[#FAF8F6]/70">
                                    <td class="p-3">
                                        <p class="font-bold text-stone-900">{{ $service->title }}</p>
                                        <span class="text-xs text-stone-400">{{ $service->category->name }}</span>
                                    </td>
                                    <td class="p-3 text-center font-semibold text-stone-700">{{ $service->orders_count }}x</td>
                                    <td class="p-3 text-center font-semibold text-emerald-700">{{ $service->completed_orders_count }}x</td>
                                    <td class="p-3 text-right font-bold text-emerald-700">
                                        Rp {{ number_format($service->total_revenue ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Klien (1 Kolom) -->
            <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-7 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-5">Klien Paling Aktif</h2>
                <div class="space-y-3">
                    @forelse($topClients as $client)
                        <div class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-4 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-bold text-stone-900">{{ $client->name }}</p>
                                <p class="text-xs text-stone-500 mt-0.5">{{ $client->orders_count }} pesanan</p>
                            </div>
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/70 px-3 py-1 rounded-full">
                                Rp {{ number_format($client->total_spent ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-stone-400">Belum ada data klien.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

</body>
</html>