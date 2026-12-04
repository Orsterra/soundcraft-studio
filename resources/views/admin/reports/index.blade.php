<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Transaksi — SoundCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FAF8F6] text-stone-900 min-h-screen antialiased print:bg-white print:text-black">

    <!-- Navbar Admin (Disembunyikan saat dicetak) -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-stone-200/80 sticky top-0 z-30 print:hidden">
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
                    <a href="{{ route('admin.services.index') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Kelola Paket Jasa</a>
                    <a href="{{ route('admin.reports.index') }}" class="text-stone-900 font-semibold border-b-2 border-amber-800 pb-1">Laporan</a>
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
    <main class="w-full px-4 sm:px-8 py-10 space-y-6 print:py-4 print:px-0">
        <!-- Kop Laporan -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-stone-200 pb-5 print:border-slate-300">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800 print:hidden">Financial Report</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-0.5">Rekap Laporan Transaksi Studio</h1>
                <p class="text-xs text-stone-500 print:text-slate-600 mt-1">
                    Periode:
                    <strong>{{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d M Y') : 'Awal' }}</strong>
                    s/d
                    <strong>{{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d M Y') : 'Sekarang' }}</strong>
                    @if(request('status'))
                        • Filter Status: <strong>{{ strtoupper(str_replace('_', ' ', request('status'))) }}</strong>
                    @endif
                </p>
            </div>
            <button onclick="window.print()"
                    class="bg-stone-900 hover:bg-stone-800 text-white px-6 py-3 rounded-full text-xs font-semibold shadow-sm transition print:hidden">
                🖨️ Cetak Laporan
            </button>
        </div>

        <!-- Form Filter (Disembunyikan saat dicetak) -->
        <form method="GET" action="{{ route('admin.reports.index') }}"
              class="bg-white border border-stone-200/90 rounded-2xl p-4 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-4 items-end print:hidden">
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                       class="w-full bg-[#FAF8F6] border border-stone-200 rounded-xl px-3.5 py-2 text-sm text-stone-800 focus:bg-white focus:border-amber-800 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                       class="w-full bg-[#FAF8F6] border border-stone-200 rounded-xl px-3.5 py-2 text-sm text-stone-800 focus:bg-white focus:border-amber-800 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Status Proyek</label>
                <select name="status"
                        class="w-full bg-[#FAF8F6] border border-stone-200 rounded-xl px-3.5 py-2 text-sm text-stone-800 focus:bg-white focus:border-amber-800 focus:outline-none">
                    <option value="">-- Semua Status --</option>
                    <option value="pending_payment" {{ request('status') === 'pending_payment' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="revision" {{ request('status') === 'revision' ? 'selected' : '' }}>Revision</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="flex-1 bg-stone-900 hover:bg-stone-800 text-white py-2.5 rounded-xl text-sm font-semibold transition">
                    Filter
                </button>
                <a href="{{ route('admin.reports.index') }}"
                   class="bg-stone-100 hover:bg-stone-200 px-4 py-2.5 rounded-xl text-sm font-medium text-stone-600 transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Ringkasan Angka Hasil Filter -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-sm print:border-slate-300">
                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider print:text-slate-600">Jumlah Transaksi</p>
                <p class="text-2xl font-bold text-stone-900 mt-1.5">{{ $totalOrders }} <span class="text-sm font-normal text-stone-400">Pesanan</span></p>
            </div>
            <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-sm print:border-slate-300">
                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider print:text-slate-600">Pendapatan Selesai (Completed)</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1.5">Rp {{ number_format($completedRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-sm print:border-slate-300">
                <p class="text-xs font-semibold text-stone-400 uppercase tracking-wider print:text-slate-600">Nilai Proyek Berjalan</p>
                <p class="text-2xl font-bold text-amber-900 mt-1.5">Rp {{ number_format($ongoingRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabel Data Laporan -->
        <div class="bg-white border border-stone-200/90 rounded-2xl overflow-hidden shadow-sm print:border-slate-300">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAF8F6] border-b border-stone-200/80 text-stone-500 text-xs uppercase tracking-wider print:bg-slate-100 print:text-black">
                        <tr>
                            <th class="p-4 font-semibold">Tanggal</th>
                            <th class="p-4 font-semibold">Kode Order</th>
                            <th class="p-4 font-semibold">Klien</th>
                            <th class="p-4 font-semibold">Layanan</th>
                            <th class="p-4 font-semibold">Pembayaran</th>
                            <th class="p-4 font-semibold">Status</th>
                            <th class="p-4 font-semibold text-right">Nominal</th>
                            <th class="p-4 font-semibold text-center print:hidden">Invoice</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 print:divide-slate-300">
                        @forelse($orders as $order)
                            <tr class="hover:bg-[#FAF8F6]/70">
                                <td class="p-4 text-xs text-stone-500 print:text-black">{{ $order->created_at->format('d/m/Y') }}</td>
                                <td class="p-4 font-mono text-xs font-bold text-amber-800 print:text-black">{{ $order->order_code }}</td>
                                <td class="p-4 font-medium text-stone-800">{{ $order->client->name }}</td>
                                <td class="p-4 font-semibold text-stone-900">{{ $order->service->title }}</td>
                                <td class="p-4 text-xs font-semibold">{{ strtoupper($order->payment->payment_status) }}</td>
                                <td class="p-4 text-xs font-semibold">{{ str_replace('_', ' ', strtoupper($order->status)) }}</td>
                                <td class="p-4 text-right font-bold text-stone-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="p-4 text-center print:hidden">
                                    <a href="{{ route('orders.invoice', $order) }}" class="text-xs font-bold text-amber-800 hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-10 text-center text-stone-400">Tidak ada data transaksi pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>