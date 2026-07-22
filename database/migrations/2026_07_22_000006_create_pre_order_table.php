<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pre_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('kode_booking')->unique();
            $table->date('tanggal_pesan');
            $table->dateTime('jadwal_kedatangan');
            $table->enum('status', ['menunggu', 'checkin', 'diproses', 'selesai', 'batal'])->default('menunggu');
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pre_order');
    }
};
