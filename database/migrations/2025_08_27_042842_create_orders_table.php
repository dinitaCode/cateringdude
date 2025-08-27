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
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->dateTime('scheduled_order'); //tanggal dan jam kapan order dibutuhkan
            $table->enum('delivery_type', ['pickup', 'delivery'])->default('delivery');
            $table->decimal('subtotal', 12, 2)->default(0);   // harga barang sebelum ongkir
            $table->decimal('delivery_fee', 12, 2)->default(0); // biaya antar, 0 kalau pickup
            $table->decimal('total_amount', 12, 2);
            $table->enum('order_status', ['pending','confirmed','completed','cancelled'])->default('pending');
            $table->timestamps(); //tanggal jam transaksi dibuat dan diupdate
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
