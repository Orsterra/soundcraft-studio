<?php

use App\Models\Service;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

// API 1: Daftar katalog layanan jasa musik beserta kategorinya
Route::get('/services', function () {
    return response()->json([
        'status' => 'success',
        'data' => Service::with('category')->get(),
    ]);
});

// API 2: Cek status progres pesanan berdasarkan kode order (misal: /api/orders/ORD-20261202-XXXX)
Route::get('/orders/{order_code}', function ($order_code) {
    $order = Order::with(['service', 'payment'])
        ->where('order_code', $order_code)
        ->first();

    if (!$order) {
        return response()->json(['status' => 'error', 'message' => 'Pesanan tidak ditemukan'], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $order,
    ]);
});