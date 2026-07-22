<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('qr_code_meja_id')->constrained('qr_code_meja')->onDelete('cascade');
            $table->string('kode_pesanan')->unique();
            $table->decimal('total', 10, 2);
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'dibayar'])->default('menunggu');
            $table->integer('estimasi_menit')->default(15);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
