<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Order {{ $order->order_code }} — SoundCraft Studio</title>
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
    <main class="max-w-5xl mx-auto py-10 px-4 sm:px-6 space-y-6">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-stone-600 hover:text-stone-900 transition">
                ← Kembali ke Pesanan Masuk
            </a>
            <a href="{{ route('orders.invoice', $order) }}"
               class="bg-white hover:bg-stone-50 border border-stone-200 px-5 py-2.5 rounded-full text-xs font-semibold text-stone-800 shadow-sm transition">
                📄 Lihat & Cetak Invoice
            </a>
        </div>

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

        <!-- 1. Kartu Info Proyek & Brief Klien -->
        <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                <div>
                    <span class="font-mono text-xs font-bold text-amber-800 bg-amber-50 border border-amber-200/70 px-3 py-1 rounded-full">
                        {{ $order->order_code }}
                    </span>
                    <h1 class="text-2xl font-bold text-stone-900 mt-2">{{ $order->service->title }}</h1>
                    <p class="text-sm text-stone-500 mt-1">
                        Klien: <strong class="text-stone-800">{{ $order->client->name }}</strong> ({{ $order->client->email }})
                    </p>
                </div>

                <div class="md:text-right">
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold
                        {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-700 border border-red-200' :
                           ($order->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                           'bg-amber-100/80 text-amber-900 border border-amber-200') }}">
                        STATUS: {{ str_replace('_', ' ', strtoupper($order->status)) }}
                    </span>
                    <p class="text-2xl font-bold text-stone-900 mt-2">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    <p class="text-xs text-stone-500 mt-0.5">Revisi: {{ $order->revision_count }} / {{ $order->service->max_revisions }}x</p>
                </div>
            </div>

            <div class="bg-[#FAF8F6] border border-stone-200/70 rounded-2xl p-4 text-sm text-stone-700">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-1">Brief dari Klien</span>
                {{ $order->brief_notes }}
            </div>

            @if($order->reference_link)
                <p class="text-xs text-stone-500">
                    🔗 Referensi Klien:
                    <a href="{{ $order->reference_link }}" target="_blank" class="font-semibold text-amber-800 hover:underline">{{ $order->reference_link }}</a>
                </p>
            @endif

            @if($order->status === 'cancelled')
                <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-800">
                    <strong>❌ Pesanan Dibatalkan:</strong> {{ $order->cancel_reason ?? 'Dibatalkan.' }}
                </div>
            @endif
        </div>

        <!-- 2. Verifikasi Pembayaran -->
        <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="text-lg font-bold text-stone-900">1. Verifikasi Bukti Transfer</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $order->payment->payment_status === 'verified' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                       ($order->payment->payment_status === 'rejected' ? 'bg-red-50 text-red-700 border border-red-200' :
                       'bg-amber-50 text-amber-800 border border-amber-200') }}">
                    {{ strtoupper($order->payment->payment_status) }}
                </span>
            </div>

            @if($order->payment->proof_file)
                <div class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-stone-500">Metode Pengirim: <strong class="text-stone-800">{{ $order->payment->payment_method }}</strong></p>
                        <a href="{{ asset('storage/' . $order->payment->proof_file) }}" target="_blank"
                           class="inline-block mt-1 text-sm font-bold text-amber-800 hover:underline">
                            🖼️ Buka Gambar Bukti Transfer →
                        </a>
                    </div>

                    @if($order->status !== 'cancelled')
                        <form action="{{ route('admin.orders.verify', $order) }}" method="POST" class="flex flex-wrap gap-2">
                            @csrf
                            <button name="payment_status" value="verified"
                                    class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-full text-xs font-semibold transition">
                                ✅ Terima & Mulai Produksi
                            </button>
                            <button name="payment_status" value="rejected"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full text-xs font-semibold transition">
                                ❌ Tolak Bukti
                            </button>
                        </form>
                    @endif
                </div>
            @else
                <p class="text-sm text-stone-400">Klien belum mengunggah bukti pembayaran.</p>
            @endif
        </div>

        <!-- 3. Upload Hasil Produksi Audio -->
        <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <h2 class="text-lg font-bold text-stone-900">2. Kirim Hasil Produksi Audio ke Klien</h2>

            @if($order->status !== 'cancelled')
                <form action="{{ route('admin.orders.deliverable', $order) }}" method="POST" enctype="multipart/form-data"
                      class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-5 space-y-4">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Tipe File Audio</label>
                            <select name="file_type" class="w-full bg-white border border-stone-200 rounded-xl p-2.5 text-sm text-stone-800 focus:border-amber-800 focus:outline-none">
                                <option value="draft_audio">Draft Preview (MP3)</option>
                                <option value="final_master">Final Master (WAV / ZIP Stems)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Pilih File Audio</label>
                            <input type="file" name="audio_file" required
                                   class="w-full bg-white border border-stone-200 rounded-xl p-2 text-sm text-stone-600 file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1.5">Catatan untuk Klien</label>
                        <input type="text" name="notes" placeholder="Contoh: Draft 1 sudah di-mixing vokal, silakan dicek..."
                               class="w-full bg-white border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:border-amber-800 focus:outline-none">
                    </div>
                    <button type="submit" class="bg-stone-900 hover:bg-stone-800 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition">
                        🚀 Upload & Kirim Audio
                    </button>
                </form>
            @endif

            <div class="space-y-3">
                <h3 class="text-sm font-bold text-stone-700">Riwayat File Proyek Ini:</h3>
                @forelse($order->deliverables as $item)
                    <div class="bg-[#FAF8F6] border border-stone-200/80 rounded-2xl p-4">
                        <div class="flex justify-between items-center text-xs text-stone-500 mb-1">
                            <span><strong class="text-stone-900">{{ $item->sender->name }}</strong> • {{ strtoupper(str_replace('_', ' ', $item->file_type)) }} (Versi #{{ $item->version_number }})</span>
                            <span>{{ $item->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-sm text-stone-700 my-1.5">{{ $item->notes }}</p>
                        @if($item->file_path !== '-')
                            <audio controls class="w-full h-9 mt-2">
                                <source src="{{ asset('storage/' . $item->file_path) }}">
                            </audio>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-stone-400">Belum ada file yang diunggah.</p>
                @endforelse
            </div>
        </div>

        <!-- 4. Kotak Pembatalan Order oleh Admin -->
        @if(!in_array($order->status, ['completed', 'cancelled']))
            <div class="bg-white border border-red-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                <h2 class="text-sm font-bold text-red-700 mb-1">Batalkan Pesanan Ini (Admin)</h2>
                <p class="text-xs text-stone-500 mb-4">Gunakan fitur ini jika file mentahan klien bermasalah atau jadwal studio tidak memungkinkan.</p>
                <form action="{{ route('admin.orders.cancel', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin membatalkan pesanan klien ini?')"
                      class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="text" name="cancel_reason" required placeholder="Alasan pembatalan (misal: File stems rusak / jadwal penuh)..."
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