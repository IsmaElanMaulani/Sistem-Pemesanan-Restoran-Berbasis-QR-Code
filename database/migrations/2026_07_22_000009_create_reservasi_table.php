<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('jenis_event', ['wedding', 'meeting']);
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('jumlah_tamu');
            $table->string('paket');
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'batal'])->default('menunggu');
            $table->decimal('total_biaya', 10, 2);
            $table->timestamps();

            $table->unique(['tanggal', 'jam_mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
