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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Kasir yang melayani
            $table->string('nomor_transaksi')->unique();
            $table->decimal('total_harga', 12, 2);
            $table->enum('metode_pembayaran', ['tunai', 'qris']); // [cite: 18]
            $table->decimal('uang_diterima', 12, 2)->nullable(); // Jika tunai [cite: 24]
            $table->enum('status', ['pending', 'lunas'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
