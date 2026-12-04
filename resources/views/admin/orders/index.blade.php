<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk — SoundCraft Studio</title>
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
                    <a href="{{ route('admin.orders.index') }}" class="text-stone-900 font-semibold border-b-2 border-amber-800 pb-1">Pesanan Masuk</a>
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
    <main class="w-full px-4 sm:px-8 py-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Order Management</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-0.5">Daftar Semua Pesanan Klien</h1>
            </div>
            <div class="bg-white border border-stone-200/90 px-5 py-3 rounded-2xl shadow-sm">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 block">Total Pendapatan Selesai</span>
                <span class="text-lg font-bold text-emerald-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Form Pencarian & Filter Status -->
        <form method="GET" action="{{ route('admin.orders.index') }}"
              class="bg-white border border-stone-200/90 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode order, nama layanan, atau nama klien..."
                   class="flex-1 bg-[#FAF8F6] border border-stone-200/80 rounded-xl px-4 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:outline-none transition">
            <select name="status"
                    class="bg-[#FAF8F6] border border-stone-200/80 rounded-xl px-4 py-2.5 text-sm font-medium text-stone-700 focus:bg-white focus:border-amber-800 focus:outline-none transition">
                <option value="">-- Semua Status --</option>
                <option value="pending_payment" {{ request('status') === 'pending_payment' ? 'selected' : '' }}>Pending Payment</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="revision" {{ request('status') === 'revision' ? 'selected' : '' }}>Revision</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit"
                    class="bg-stone-900 hover:bg-stone-800 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
                Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.orders.index') }}"
                   class="bg-stone-100 hover:bg-stone-200 text-stone-600 px-4 py-2.5 rounded-xl text-sm font-medium text-center transition">
                    Reset
                </a>
            @endif
        </form>

        <!-- Tabel Daftar Pesanan -->
        <div class="bg-white border border-stone-200/90 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAF8F6] border-b border-stone-200/80 text-stone-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="p-4 font-semibold">Kode</th>
                            <th class="p-4 font-semibold">Klien</th>
                            <th class="p-4 font-semibold">Paket Layanan</th>
                            <th class="p-4 font-semibold">Status Bayar</th>
                            <th class="p-4 font-semibold">Status Kerja</th>
                            <th class="p-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-[#FAF8F6]/70 transition">
                                <td class="p-4 font-mono text-xs font-bold text-amber-800">{{ $order->order_code }}</td>
                                <td class="p-4 font-medium text-stone-800">{{ $order->client->name }}</td>
                                <td class="p-4 font-semibold text-stone-900">{{ $order->service->title }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold
                                        {{ $order->payment->payment_status === 'verified' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                                           ($order->payment->payment_status === 'rejected' ? 'bg-red-50 text-red-700 border border-red-200' :
                                           'bg-amber-50 text-amber-800 border border-amber-200') }}">
                                        {{ strtoupper($order->payment->payment_status) }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold
                                        {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-700 border border-red-200' :
                                           ($order->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                                           'bg-stone-100 text-stone-700 border border-stone-200') }}">
                                        {{ str_replace('_', ' ', strtoupper($order->status)) }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-block bg-stone-900 hover:bg-stone-800 text-white px-4 py-1.5 rounded-full text-xs font-semibold transition">
                                        Kelola Order →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-stone-400">Tidak ada pesanan yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>