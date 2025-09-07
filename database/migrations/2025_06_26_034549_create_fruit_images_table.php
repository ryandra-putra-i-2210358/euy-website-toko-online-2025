<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fruit_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fruit_id')->constrained()->onDelete('cascade');
            $table->string('image'); // Nama file gambar tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fruit_images');
    }
};
