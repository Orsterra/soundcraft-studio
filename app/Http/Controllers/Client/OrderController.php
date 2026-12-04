<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Deliverable;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan milik klien (dengan pencarian & filter status)
    public function index(Request $request)
    {
        $orders = Order::with(['service', 'payment'])
            ->where('client_id', auth()->id())
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('order_code', 'like', '%' . $search . '%')
                      ->orWhereHas('service', fn ($sq) => $sq->where('title', 'like', '%' . $search . '%'));
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->get();

        return view('client.orders.index', compact('orders'));
    }

    // Menyimpan pesanan baru dari klien
    public function store(Request $request, Service $service)
    {
        $request->validate([
            'brief_notes' => 'required|string|min:10',
            'reference_link' => 'nullable|url',
            'raw_file' => 'nullable|file|mimes:mp3,wav,zip,rar|max:20480', // Maks 20MB
        ]);

        $order = DB::transaction(function () use ($request, $service) {
            // 1. Buat data di tabel orders
            $order = Order::create([
                'order_code' => 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                'client_id' => auth()->id(),
                'service_id' => $service->id,
                'brief_notes' => $request->brief_notes,
                'reference_link' => $request->reference_link,
                'total_price' => $service->base_price,
                'status' => 'pending_payment',
            ]);

            // 2. Buat tagihan otomatis di tabel payments
            Payment::create([
                'order_id' => $order->id,
                'amount' => $service->base_price,
                'payment_method' => 'Transfer Bank / QRIS',
                'payment_status' => 'unpaid',
            ]);

            // 3. Jika klien melampirkan file mentahan, simpan ke deliverables
            if ($request->hasFile('raw_file')) {
                $path = $request->file('raw_file')->store('deliverables', 'public');
                Deliverable::create([
                    'order_id' => $order->id,
                    'sender_id' => auth()->id(),
                    'file_type' => 'raw_stems',
                    'file_path' => $path,
                    'notes' => 'File mentahan / demo awal dari klien.',
                    'version_number' => 1,
                ]);
            }

            return $order;
        });

        Notification::sendToAdmins(
            $order->id,
            'Pesanan Baru Masuk',
            auth()->user()->name . ' memesan "' . $service->title . '" (' . $order->order_code . ').'
        );

        return redirect()->route('client.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Silakan unggah bukti pembayaran.');
    }

    // Detail pesanan, upload bukti bayar, & riwayat file audio
    public function show(Order $order)
    {
        abort_if($order->client_id !== auth()->id(), 403);

        $order->load(['service.category', 'payment', 'deliverables.sender']);
        return view('client.orders.show', compact('order'));
    }

    // Upload bukti transfer pembayaran
    public function uploadPayment(Request $request, Order $order)
    {
        abort_if($order->client_id !== auth()->id(), 403);

        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat dibayar.');
        }

        $request->validate([
            'payment_method' => 'required|string|max:50',
            'proof_file' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('proof_file')->store('payments', 'public');

        $order->payment->update([
            'payment_method' => $request->payment_method,
            'proof_file' => $path,
            'payment_status' => 'unpaid',
            'paid_at' => now(),
        ]);

        Notification::sendToAdmins(
            $order->id,
            'Bukti Pembayaran Diunggah',
            auth()->user()->name . ' mengunggah bukti transfer untuk order ' . $order->order_code . '.'
        );

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi Produser.');
    }

    // Klien mengajukan revisi atau menyetujui hasil akhir (ACC)
    public function reviewAction(Request $request, Order $order)
    {
        abort_if($order->client_id !== auth()->id(), 403);

        if ($request->action === 'approve') {
            $order->update(['status' => 'completed']);

            Notification::sendToAdmins(
                $order->id,
                'Pesanan Disetujui (ACC)',
                auth()->user()->name . ' menyetujui hasil akhir untuk order ' . $order->order_code . '.'
            );

            return back()->with('success', 'Pesanan selesai! Terima kasih telah menggunakan jasa kami.');
        }

        if ($request->action === 'revision') {
            if ($order->revision_count >= $order->service->max_revisions) {
                return back()->with('error', 'Kuota revisi maksimal untuk paket ini sudah habis.');
            }

            $request->validate(['revision_notes' => 'required|string']);

            $order->increment('revision_count');
            $order->update(['status' => 'revision']);

            Deliverable::create([
                'order_id' => $order->id,
                'sender_id' => auth()->id(),
                'file_type' => 'raw_stems',
                'file_path' => '-',
                'notes' => 'CATATAN REVISI #' . $order->revision_count . ': ' . $request->revision_notes,
                'version_number' => $order->revision_count,
            ]);

            Notification::sendToAdmins(
                $order->id,
                'Permintaan Revisi #' . $order->revision_count,
                auth()->user()->name . ' meminta revisi pada ' . $order->order_code . ': ' . $request->revision_notes
            );

            return back()->with('success', 'Permintaan revisi terkirim ke Produser.');
        }
    }

    // Menampilkan halaman Invoice siap cetak (bisa diakses Klien pemilik order & Admin)
    public function invoice(Order $order)
    {
        abort_if($order->client_id !== auth()->id() && auth()->user()->role !== 'admin', 403);

        $order->load(['client', 'service.category', 'payment']);
        return view('invoices.show', compact('order'));
    }

    // Klien membatalkan pesanan (hanya jika status masih pending_payment)
    public function cancel(Request $request, Order $order)
    {
        abort_if($order->client_id !== auth()->id(), 403);

        if ($order->status !== 'pending_payment') {
            return back()->with('error', 'Pesanan yang sudah diverifikasi atau dikerjakan tidak dapat dibatalkan.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|min:5|max:255',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancel_reason' => $request->cancel_reason,
        ]);

        if ($order->payment && $order->payment->proof_file) {
            $order->payment->update(['payment_status' => 'rejected']);
        }

        Notification::sendToAdmins(
            $order->id,
            'Pesanan Dibatalkan Klien',
            auth()->user()->name . ' membatalkan order ' . $order->order_code . '. Alasan: ' . $request->cancel_reason
        );

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}