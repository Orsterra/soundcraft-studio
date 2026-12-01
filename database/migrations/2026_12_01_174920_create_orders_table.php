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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique(); // Contoh: ORD-20261202-001
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->text('brief_notes'); // Detail BPM, genre, nuansa lagu
            $table->string('reference_link')->nullable(); // Link referensi YouTube/Spotify
            $table->decimal('total_price', 12, 2);
            $table->enum('status', ['pending_payment', 'in_progress', 'revision', 'completed', 'cancelled'])->default('pending_payment');
            $table->integer('revision_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
