<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Models\Notification;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Katalog Layanan & Detail Jasa)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services/{service}', [HomeController::class, 'showService'])->name('services.show');

// Pengalihan Dashboard Berdasarkan Role setelah Login
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('client.orders.index');
})->middleware(['auth'])->name('dashboard');

// Route Umum untuk Semua Pengguna yang Login (Client & Admin)
Route::middleware('auth')->group(function () {
    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cetak Invoice
    Route::get('/orders/{order}/invoice', [ClientOrderController::class, 'invoice'])->name('orders.invoice');

    // Notifikasi
    Route::get('/notifications/{notification}/read', function (Notification $notification) {
        abort_if($notification->user_id !== auth()->id(), 403);
        $notification->update(['is_read' => true]);

        if ($notification->order_id) {
            return auth()->user()->role === 'admin'
                ? redirect()->route('admin.orders.show', $notification->order_id)
                : redirect()->route('client.orders.show', $notification->order_id);
        }

        return back();
    })->name('notifications.read');

    Route::post('/notifications/read-all', function () {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back();
    })->name('notifications.readAll');
});

// Route Khusus Client
Route::middleware(['auth'])->prefix('client')->name('client.')->group(function () {
    Route::get('/orders', [ClientOrderController::class, 'index'])->name('orders.index');
    Route::post('/services/{service}/order', [ClientOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [ClientOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/payment', [ClientOrderController::class, 'uploadPayment'])->name('orders.payment');
    Route::post('/orders/{order}/review', [ClientOrderController::class, 'reviewAction'])->name('orders.review');
    Route::post('/orders/{order}/cancel', [ClientOrderController::class, 'cancel'])->name('orders.cancel');
});

// Route Khusus Admin / Produser
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/verify', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify');
    Route::post('/orders/{order}/deliverable', [AdminOrderController::class, 'uploadDeliverable'])->name('orders.deliverable');
    Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

    Route::resource('services', AdminServiceController::class)->except(['show', 'edit', 'update']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';