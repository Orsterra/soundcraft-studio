<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Helper praktis untuk mengirim notifikasi ke semua akun Admin/Produser
    public static function sendToAdmins($orderId, $title, $message)
    {
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            self::create([
                'user_id' => $admin->id,
                'order_id' => $orderId,
                'title' => $title,
                'message' => $message,
            ]);
        }
    }
}