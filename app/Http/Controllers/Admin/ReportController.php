<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['client', 'service.category', 'payment'])->latest();

        // Filter berdasarkan tanggal mulai
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter berdasarkan status pesanan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        // Ringkasan dari hasil filter
        $totalOrders = $orders->count();
        $completedRevenue = $orders->where('status', 'completed')->sum('total_price');
        $ongoingRevenue = $orders->whereIn('status', ['in_progress', 'revision'])->sum('total_price');

        return view('admin.reports.index', compact(
            'orders',
            'totalOrders',
            'completedRevenue',
            'ongoingRevenue'
        ));
    }
}