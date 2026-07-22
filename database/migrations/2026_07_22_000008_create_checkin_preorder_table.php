<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkin_preorder', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pre_order_id')->unique()->constrained('pre_order')->onDelete('cascade');
            $table->foreignId('kasir_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('waktu_checkin');
            $table->string('status_checkin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkin_preorder');
    }
};
