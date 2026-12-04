<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya — SoundCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FAF8F6] text-stone-900 min-h-screen antialiased">

    <!-- Navbar Client -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-stone-200/80 sticky top-0 z-30">
        <div class="w-full px-4 sm:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-lg font-bold text-stone-900 tracking-tight">
                    <span class="w-8 h-8 rounded-xl bg-amber-900 text-white flex items-center justify-center text-sm shadow-sm">🎛️</span>
                    <span>SoundCraft</span>
                </a>
                <div class="hidden sm:flex items-center space-x-6 text-sm">
                    <a href="{{ route('home') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Katalog Layanan</a>
                    <a href="{{ route('client.orders.index') }}" class="text-stone-900 font-semibold border-b-2 border-amber-800 pb-1">Pesanan Saya</a>
                </div>
            </div>

            <div class="flex items-center space-x-4 text-sm">
                <x-notification-bell />
                <span class="hidden md:inline text-stone-600 font-medium">Halo, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="border-l border-stone-200 pl-4">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="w-full px-4 sm:px-8 py-10 space-y-6">
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Client Workspace</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-0.5">Riwayat Pesanan Saya</h1>
            </div>
            <a href="{{ route('home') }}#services"
               class="inline-flex items-center justify-center bg-stone-900 hover:bg-stone-800 text-white px-6 py-3 rounded-full text-xs font-semibold shadow-sm transition">
                + Pesan Jasa Baru
            </a>
        </div>

        <!-- Form Pencarian & Filter Status -->
        <form method="GET" action="{{ route('client.orders.index') }}"
              class="bg-white border border-stone-200/90 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode order atau nama layanan..."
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
                <a href="{{ route('client.orders.index') }}"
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
                            <th class="p-4 font-semibold">Kode Order</th>
                            <th class="p-4 font-semibold">Layanan</th>
                            <th class="p-4 font-semibold">Total Biaya</th>
                            <th class="p-4 font-semibold">Pembayaran</th>
                            <th class="p-4 font-semibold">Status Proyek</th>
                            <th class="p-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-[#FAF8F6]/70 transition">
                                <td class="p-4 font-mono text-xs font-bold text-amber-800">{{ $order->order_code }}</td>
                                <td class="p-4 font-semibold text-stone-900">{{ $order->service->title }}</td>
                                <td class="p-4 font-semibold text-stone-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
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
                                <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('orders.invoice', $order) }}"
                                       class="inline-block bg-stone-100 hover:bg-stone-200 text-stone-700 px-3 py-1.5 rounded-full text-xs font-semibold transition">
                                        Invoice
                                    </a>
                                    <a href="{{ route('client.orders.show', $order) }}"
                                       class="inline-block bg-stone-900 hover:bg-stone-800 text-white px-4 py-1.5 rounded-full text-xs font-semibold transition">
                                        Detail & Audio →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-12 text-center text-stone-400">
                                    <p class="text-sm mb-3">Belum ada pesanan yang ditemukan.</p>
                                    <a href="{{ route('home') }}#services" class="text-xs font-bold text-amber-800 hover:underline">
                                        Jelajahi Paket Layanan Studio →
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>