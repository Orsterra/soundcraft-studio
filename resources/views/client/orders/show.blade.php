<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order {{ $order->order_code }} — SoundCraft Studio</title>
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
                <span class="hidden md:inline text-stone-600 font-medium">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="border-l border-stone-200 pl-4">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-5xl mx-auto py-10 px-4 sm:px-6 space-y-6">
        <!-- Bar Navigasi Atas & Tombol Invoice -->
        <div class="flex flex-wrap justify-between items-center gap-3">
            <a href="{{ route('client.orders.index') }}" class="text-sm font-semibold text-stone-600 hover:text-stone-900 transition">
                ← Kembali ke Riwayat Pesanan
            </a>
            <a href="{{ route('orders.invoice', $order) }}"
               class="bg-white hover:bg-stone-50 border border-stone-200 px-5 py-2.5 rounded-full text-xs font-semibold text-stone-800 shadow-sm transition">
                📄 Lihat & Cetak Invoice
            </a>
        </div>

        <!-- Notifikasi Alert -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl text-sm font-medium">
                ⚠️ {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 1. Kartu Ringkasan Proyek -->
        <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                <div class="space-y-3 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-amber-800 bg-amber-50 border border-amber-200/70 px-3 py-1 rounded-full">
                            {{ $order->order_code }}
                        </span>
                        <span class="text-xs font-medium text-stone-400">
                            • {{ $order->service->category->name }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-stone-900">{{ $order->service->title }}</h1>

                    <div class="bg-[#FAF8F6] border border-stone-200/70 rounded-2xl p-4 text-sm text-stone-600 leading-relaxed">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-1">Brief & Catatan Proyek</span>
                        {{ $order->brief_notes }}
                    </div>

                    @if($order->reference_link)
                        <p class="text-xs text-stone-500 pt-1">
                            🔗 Link Referensi:
                            <a href="{{ $order->reference_link }}" target="_blank" class="font-semibold text-amber-800 hover:underline">
                                {{ $order->reference_link }}
                            </a>
                        </p>
                    @endif
                </div>

                <div class="w-full md:w-auto md:text-right bg-[#FAF8F6] border border-stone-200/70 rounded-2xl p-5 flex flex-row md:flex-col justify-between items-center md:items-end gap-2">
                    <div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold
                            {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-700 border border-red-200' :
                               ($order->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                               'bg-amber-100/80 text-amber-900 border border-amber-200') }}">
                            {{ str_replace('_', ' ', strtoupper($order->status)) }}
                        </span>
                        <p class="text-xs text-stone-500 mt-2">
                            Kuota Revisi: <strong class="text-stone-800">{{ $order->revision_count }} / {{ $order->service->max_revisions }}x</strong>
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="block text-[11px] text-stone-400">Total Biaya</span>
                        <p class="text-2xl font-bold text-stone-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            @if($order->status === 'cancelled')
                <div class="mt-5 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-800">
                    <strong>❌ Pesanan Dibatalkan:</strong> {{ $order->cancel_reason ?? 'Dibatalkan.' }}
                </div>
            @endif
        </div>

        <!-- 2. Bagian Informasi & Bukti Pembayaran -->
        <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="text-lg font-bold text-stone-900">1. Informasi Pembayaran</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $order->payment->payment_status === 'verified' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                       ($order->payment->payment_status === 'rejected' ? 'bg-red-50 text-red-700 border border-red-200' :
                       'bg-amber-50 text-amber-800 border border-amber-200') }}">
                    {{ strtoupper($order->payment->payment_status) }}
                </span>
            </div>

            @if($order->payment->payment_status === 'verified')
                <div class="bg-emerald-50/80 border border-emerald-200 rounded-2xl p-4 text-sm text-emerald-800">
                    ✅ Pembayaran telah diverifikasi oleh Produser. Proyekmu sedang diproses sesuai brief.
                </div>
            @elseif($order->status === 'cancelled')
                <p class="text-sm text-stone-500">Pembayaran ditutup karena pesanan ini telah dibatalkan.</p>
            @else
                <div class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-4 mb-5 text-sm text-stone-600">
                    Silakan lakukan transfer ke Rekening <strong>BCA 1234567890</strong> a.n. <strong>SoundCraft Studio</strong>, lalu unggah bukti transfer di bawah ini:
                    @if($order->payment->proof_file)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $order->payment->proof_file) }}" target="_blank" class="text-xs font-bold text-amber-800 hover:underline">
                                🖼️ Lihat Bukti Transfer yang Terakhir Diunggah
                            </a>
                        </div>
                    @endif
                </div>

                <form action="{{ route('client.orders.payment', $order) }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-4">
                    @csrf
                    <input type="text" name="payment_method" placeholder="Bank / E-Wallet pengirim (misal: BCA)" required
                           class="bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-amber-800 focus:outline-none">
                    <input type="file" name="proof_file" accept=".jpg,.jpeg,.png" required
                           class="bg-[#FAF8F6] border border-stone-200 rounded-xl px-3 py-2 text-sm text-stone-600 file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800">
                    <button type="submit" class="bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-semibold text-sm py-2.5 transition">
                        Upload Bukti Bayar
                    </button>
                </form>
            @endif
        </div>

        <!-- 3. Ruang Kerja & Hasil Audio (Deliverables) -->
        <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h2 class="text-lg font-bold text-stone-900">2. Ruang Kerja & Hasil Audio (Deliverables)</h2>

            <div class="space-y-4">
                @forelse($order->deliverables as $item)
                    <div class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-5">
                        <div class="flex flex-wrap justify-between items-center gap-2 text-xs text-stone-500 mb-2">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-stone-900">{{ $item->sender->name }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100/80 text-amber-900">
                                    {{ strtoupper(str_replace('_', ' ', $item->file_type)) }} • Versi #{{ $item->version_number }}
                                </span>
                            </div>
                            <span>{{ $item->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <p class="text-sm text-stone-700 mb-3">{{ $item->notes }}</p>

                        @if($item->file_path !== '-')
                            <audio controls class="w-full h-10 mb-3">
                                <source src="{{ asset('storage/' . $item->file_path) }}">
                            </audio>
                            <a href="{{ asset('storage/' . $item->file_path) }}" download
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-800 hover:text-amber-950 hover:underline">
                                ⬇️ Download File Audio
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="bg-[#FAF8F6] border border-stone-200/70 rounded-2xl p-8 text-center text-sm text-stone-400">
                        Belum ada file audio yang diunggah pada proyek ini.
                    </div>
                @endforelse
            </div>

            <!-- Tombol ACC / Minta Revisi jika pesanan sedang dikerjakan/direvisi -->
            @if(in_array($order->status, ['in_progress', 'revision']))
                <div class="border-t border-stone-200 pt-6 mt-6 grid md:grid-cols-2 gap-6">
                    <!-- Kotak Setujui (ACC) -->
                    <form action="{{ route('client.orders.review', $order) }}" method="POST"
                          class="bg-emerald-50/60 border border-emerald-200/80 p-5 rounded-2xl flex flex-col justify-between space-y-4">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <div>
                            <h3 class="font-bold text-emerald-900 text-sm">Puas dengan hasil produksinya?</h3>
                            <p class="text-xs text-emerald-700/80 mt-1">Menyetujui hasil akan menyelesaikan pesanan ini secara permanen.</p>
                        </div>
                        <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white py-2.5 rounded-xl text-sm font-semibold transition">
                            ✅ Setujui & Selesaikan Pesanan
                        </button>
                    </form>

                    <!-- Kotak Ajukan Revisi -->
                    <form action="{{ route('client.orders.review', $order) }}" method="POST"
                          class="bg-amber-50/60 border border-amber-200/80 p-5 rounded-2xl space-y-3">
                        @csrf
                        <input type="hidden" name="action" value="revision">
                        <div>
                            <h3 class="font-bold text-amber-950 text-sm">Butuh Penyesuaian / Revisi?</h3>
                            <p class="text-xs text-amber-800/80 mt-0.5">Sisa kuota revisi: {{ $order->service->max_revisions - $order->revision_count }}x</p>
                        </div>
                        <input type="text" name="revision_notes" placeholder="Tuliskan bagian yang perlu direvisi (misal: vokal kurang naik)..." required
                               class="w-full bg-white border border-amber-200 rounded-xl px-3.5 py-2.5 text-xs text-stone-900 placeholder-stone-400 focus:border-amber-800 focus:outline-none">
                        <button type="submit" class="w-full bg-amber-800 hover:bg-amber-900 text-white py-2.5 rounded-xl text-sm font-semibold transition">
                            🔄 Ajukan Revisi
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- 4. Form Pembatalan Order oleh Klien -->
        @if($order->status === 'pending_payment')
            <div class="bg-white border border-red-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                <h2 class="text-sm font-bold text-red-700 mb-1">Batalkan Pesanan</h2>
                <p class="text-xs text-stone-500 mb-4">Pesanan masih dapat dibatalkan karena pembayaran belum diverifikasi oleh Produser.</p>
                <form action="{{ route('client.orders.cancel', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                      class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="text" name="cancel_reason" required placeholder="Tuliskan alasan pembatalan..."
                           class="flex-1 bg-[#FAF8F6] border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:bg-white focus:border-red-500 focus:outline-none">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
                        Batalkan Order
                    </button>
                </form>
            </div>
        @endif
    </main>

</body>
</html>