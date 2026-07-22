<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_menu_id')->constrained('kategori_menu')->onDelete('cascade');
            $table->string('nama_menu');
            $table->decimal('harga', 10, 2);
            $table->integer('stok');
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_preorder')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
