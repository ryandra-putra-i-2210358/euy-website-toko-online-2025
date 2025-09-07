<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fruits', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // URL-friendly nama
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2); // Harga dengan 2 digit desimal
            $table->decimal('price_coret', 10, 2); // Harga dengan 2 digit desimal
            $table->integer('stock')->default(0); // Jumlah stok
            $table->string('image')->nullable(); // Gambar utama
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fruits');
    }
};


