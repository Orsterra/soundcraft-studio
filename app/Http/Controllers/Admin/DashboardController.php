<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Utama (KPI Cards)
        $completedRevenue = Order::where('status', 'completed')->sum('total_price');
        $monthlyRevenue = Order::where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_price');

        $activeRevenue = Order::whereIn('status', ['in_progress', 'revision'])->sum('total_price');
        $pendingRevenue = Order::where('status', 'pending_payment')->sum('total_price');

        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'completed')->count();
        $completionRate = $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100, 1) : 0;

        $totalClients = User::where('role', 'client')->count();
        $totalServices = Service::count();

        // 2. Rincian Jumlah & Persentase per Status Pesanan
        $statuses = [
            'pending_payment' => ['label' => 'Menunggu Pembayaran', 'color' => 'bg-amber-500'],
            'in_progress'     => ['label' => 'Sedang Dikerjakan', 'color' => 'bg-blue-500'],
            'revision'        => ['label' => 'Dalam Revisi', 'color' => 'bg-purple-500'],
            'completed'       => ['label' => 'Selesai (Completed)', 'color' => 'bg-emerald-500'],
            'cancelled'       => ['label' => 'Dibatalkan', 'color' => 'bg-red-500'],
        ];

        $statusBreakdown = [];
        foreach ($statuses as $key => $info) {
            $count = Order::where('status', $key)->count();
            $statusBreakdown[] = [
                'label'      => $info['label'],
                'color'      => $info['color'],
                'count'      => $count,
                'percentage' => $totalOrders > 0 ? round(($count / $totalOrders) * 100, 1) : 0,
            ];
        }

        // 3. Tabel Layanan Jasa Terlaris (menggunakan withCount & withSum agar aman di MySQL XAMPP)
        $serviceStats = Service::with('category')
            ->withCount('orders')
            ->withCount(['orders as completed_orders_count' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->withSum(['orders as total_revenue' => function ($query) {
                $query->where('status', 'completed');
            }], 'total_price')
            ->orderByDesc('orders_count')
            ->get();

        // 4. Tabel Top 5 Klien Paling Aktif
        $topClients = User::where('role', 'client')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => function ($query) {
                $query->where('status', 'completed');
            }], 'total_price')
            ->orderByDesc('orders_count')
            ->take(5)
            ->get();

        // 5. Tabel Rekap Pesanan & Pendapatan per Bulan (Tahun Berjalan)
        $monthlyStats = Order::whereYear('created_at', now()->year)
            ->get()
            ->groupBy(fn ($order) => $order->created_at->format('m'))
            ->map(function ($ordersInMonth, $monthNumber) {
                return [
                    'month_name' => Carbon::createFromDate(now()->year, (int) $monthNumber, 1)->translatedFormat('F Y'),
                    'total_orders'    => $ordersInMonth->count(),
                    'completed_count' => $ordersInMonth->where('status', 'completed')->count(),
                    'revenue'         => $ordersInMonth->where('status', 'completed')->sum('total_price'),
                ];
            })
            ->sortKeysDesc();

        return view('admin.dashboard', compact(
            'completedRevenue',
            'monthlyRevenue',
            'activeRevenue',
            'pendingRevenue',
            'totalOrders',
            'completedOrders',
            'completionRate',
            'totalClients',
            'totalServices',
            'statusBreakdown',
            'serviceStats',
            'topClients',
            'monthlyStats'
        ));
    }
}