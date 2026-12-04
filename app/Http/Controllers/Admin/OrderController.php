<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Deliverable;
use Illuminate\Http\Request;
use App\Models\Notification;

class OrderController extends Controller
{
    // Daftar semua pesanan masuk untuk Produser
    public function index(Request $request)
    {
        $orders = Order::with(['client', 'service', 'payment'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('order_code', 'like', '%' . $search . '%')
                    ->orWhereHas('client', fn ($cq) => $cq->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('service', fn ($sq) => $sq->where('title', 'like', '%' . $search . '%'));
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->get();

        $totalRevenue = Order::where('status', 'completed')->sum('total_price');

        return view('admin.orders.index', compact('orders', 'totalRevenue'));
    }

    // Detail pesanan & panel kerja Produser
    public function show(Order $order)
    {
        $order->load(['client', 'service.category', 'payment', 'deliverables.sender']);
        return view('admin.orders.show', compact('order'));
    }

    // Verifikasi atau tolak bukti pembayaran klien
    public function verifyPayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:verified,rejected',
        ]);

        $order->payment->update([
            'payment_status' => $request->payment_status,
        ]);

        Notification::create([
            'user_id' => $order->client_id,
            'order_id' => $order->id,
            'title' => $request->payment_status === 'verified' ? 'Pembayaran Diterima' : 'Pembayaran Ditolak',
            'message' => $request->payment_status === 'verified'
                ? 'Pembayaran untuk ' . $order->order_code . ' telah diverifikasi. Produser mulai mengerjakan proyekmu!'
                : 'Bukti pembayaran untuk ' . $order->order_code . ' ditolak. Silakan unggah ulang bukti yang valid.',
        ]);

        if ($request->payment_status === 'verified') {
            $order->update(['status' => 'in_progress']);
            return back()->with('success', 'Pembayaran diverifikasi! Status pesanan sekarang: In Progress.');
        }

        return back()->with('error', 'Bukti pembayaran ditolak.');
    }

    // Produser/Admin membatalkan pesanan
    public function cancel(Request $request, Order $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak bisa dibatalkan lagi.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|min:5|max:255',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancel_reason' => $request->cancel_reason,
        ]);

        if ($order->payment && $order->payment->payment_status === 'unpaid' && $order->payment->proof_file) {
            $order->payment->update(['payment_status' => 'rejected']);
        }

        Notification::create([
            'user_id' => $order->client_id,
            'order_id' => $order->id,
            'title' => 'Pesanan Dibatalkan Produser',
            'message' => 'Order ' . $order->order_code . ' dibatalkan oleh Produser. Alasan: ' . $request->cancel_reason,
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // Upload hasil produksi audio (Draft Preview atau Final Master WAV/ZIP)
    public function uploadDeliverable(Request $request, Order $order)
    {
        $request->validate([
            'file_type' => 'required|in:draft_audio,final_master',
            'audio_file' => 'required|file|mimes:mp3,wav,zip,rar|max:51200', // Maks 50MB
            'notes' => 'nullable|string',
        ]);

        $path = $request->file('audio_file')->store('deliverables', 'public');
        $nextVersion = $order->deliverables()->count() + 1;

        Deliverable::create([
            'order_id' => $order->id,
            'sender_id' => auth()->id(),
            'file_type' => $request->file_type,
            'file_path' => $path,
            'notes' => $request->notes,
            'version_number' => $nextVersion,
        ]);

        $label = $request->file_type === 'final_master' ? 'Final Master' : 'Draft Preview';
        Notification::create([
            'user_id' => $order->client_id,
            'order_id' => $order->id,
            'title' => 'Audio ' . $label . ' Dikirim',
            'message' => 'Produser mengunggah ' . $label . ' baru untuk order ' . $order->order_code . '. Cek sekarang!',
        ]);
        
        return back()->with('success', 'File audio hasil produksi berhasil dikirim ke klien!');
    }
}