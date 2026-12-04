<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Penerima (Admin atau Client)
            $table->foreignId('order_id')->nullable()->constrained('orders')->onDelete('cascade'); // Link ke order terkait
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false); // false = belum dibaca (muncul di angka merah)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
