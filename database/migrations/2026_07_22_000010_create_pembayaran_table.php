<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->morphs('paymentable');
            $table->enum('metode', ['qris', 'gateway', 'tunai']);
            $table->enum('status', ['pending', 'lunas', 'gagal'])->default('pending');
            $table->decimal('nominal', 10, 2);
            $table->text('kode_qris')->nullable();
            $table->dateTime('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
