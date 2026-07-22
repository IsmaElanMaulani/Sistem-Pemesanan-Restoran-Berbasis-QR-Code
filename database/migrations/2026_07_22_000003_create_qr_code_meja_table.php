<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_code_meja', function (Blueprint $table) {
            $table->id();
            $table->string('kode_qr')->unique();
            $table->string('no_meja');
            $table->enum('status', ['tersedia', 'terpakai'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_code_meja');
    }
};
