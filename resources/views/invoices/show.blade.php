<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_code }} - SoundCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-200 text-slate-800 min-h-screen py-8 px-4 print:bg-white print:py-0 print:px-0">
    <!-- Bar Tombol Aksi (Hilang saat di-print / Save as PDF) -->
    <div class="max-w-3xl mx-auto mb-4 flex justify-between items-center print:hidden">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.orders.show', $order) : route('client.orders.show', $order) }}"
           class="text-sm font-medium text-slate-700 hover:text-slate-950">
            ← Kembali ke Detail Pesanan
        </a>
        <button onclick="window.print()"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-bold shadow">
            🖨️ Cetak / Simpan PDF
        </button>
    </div>

    <!-- Lembar Dokumen Invoice -->
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8 md:p-12 print:shadow-none print:rounded-none print:p-6">
        <!-- Header Studio & Nomor Invoice -->
        <div class="flex flex-col sm:flex-row justify-between items-start border-b border-slate-200 pb-6 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-indigo-600">🎛️ SoundCraft Studio</h1>
                <p class="text-xs text-slate-500 mt-1">Custom Beat Production, Mixing & Mastering, Sound Design</p>
                <p class="text-xs text-slate-500">Surabaya, Indonesia • admin@soundcraft.test</p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs uppercase tracking-widest text-slate-400 font-bold">INVOICE TAGIHAN</span>
                <p class="text-lg font-mono font-bold text-slate-900 mt-0.5">INV-{{ str_replace('ORD-', '', $order->order_code) }}</p>
                <p class="text-xs text-slate-500 mt-1">Tanggal Order: {{ $order->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Info Klien & Status Pembayaran -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-slate-200">
            <div>
                <p class="text-xs font-bold uppercase text-slate-400 mb-1">Ditagihkan Kepada:</p>
                <p class="font-bold text-slate-900">{{ $order->client->name }}</p>
                <p class="text-sm text-slate-600">{{ $order->client->email }}</p>
                @if($order->client->phone)
                    <p class="text-sm text-slate-600">{{ $order->client->phone }}</p>
                @endif
            </div>
            <div class="sm:text-right">
                <p class="text-xs font-bold uppercase text-slate-400 mb-1">Status Pembayaran:</p>
                @if($order->payment->payment_status === 'verified')
                    <span class="inline-block border-2 border-emerald-600 text-emerald-700 font-extrabold px-3 py-1 rounded text-sm tracking-wider">
                        LUNAS / VERIFIED
                    </span>
                @else
                    <span class="inline-block border-2 border-amber-500 text-amber-600 font-extrabold px-3 py-1 rounded text-sm tracking-wider">
                        {{ strtoupper($order->payment->payment_status) }}
                    </span>
                @endif
                <p class="text-xs text-slate-500 mt-2">Metode: {{ $order->payment->payment_method }}</p>
                @if($order->payment->paid_at)
                    <p class="text-xs text-slate-500">Dibayar pada: {{ \Carbon\Carbon::parse($order->payment->paid_at)->format('d M Y H:i') }}</p>
                @endif
            </div>
        </div>

        <!-- Tabel Rincian Layanan -->
        <div class="py-6">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b-2 border-slate-300 text-slate-600 text-xs uppercase">
                        <th class="py-3">Deskripsi Layanan Audio</th>
                        <th class="py-3 text-center">Estimasi</th>
                        <th class="py-3 text-center">Kuota Revisi</th>
                        <th class="py-3 text-right">Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="py-4 pr-4">
                            <p class="font-bold text-slate-900">{{ $order->service->title }}</p>
                            <p class="text-xs text-indigo-600 font-medium mt-0.5">Kategori: {{ $order->service->category->name }}</p>
                            <p class="text-xs text-slate-500 mt-2"><strong>Kode Order:</strong> {{ $order->order_code }}</p>
                            <p class="text-xs text-slate-500 mt-1"><strong>Catatan Brief:</strong> {{ $order->brief_notes }}</p>
                        </td>
                        <td class="py-4 text-center text-slate-600">{{ $order->service->estimated_days }} Hari</td>
                        <td class="py-4 text-center text-slate-600">{{ $order->revision_count }} / {{ $order->service->max_revisions }}x</td>
                        <td class="py-4 text-right font-semibold text-slate-900">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Total Akhir -->
        <div class="border-t-2 border-slate-300 pt-4 flex justify-end">
            <div class="w-full sm:w-64 space-y-2 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-slate-900 border-t border-slate-200 pt-2">
                    <span>Total Tagihan</span>
                    <span class="text-indigo-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer Dokumen -->
        <div class="mt-12 pt-6 border-t border-slate-200 text-center text-xs text-slate-400">
            <p>Dokumen ini diterbitkan secara sah oleh sistem <strong>SoundCraft Studio</strong>.</p>
            <p class="mt-1">Terima kasih telah mempercayakan produksi audio dan musik Anda kepada kami.</p>
        </div>
    </div>
</body>
</html>