<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixElectronicImagesColumn extends Migration
{
    public function up()
    {
        Schema::table('electronic_images', function (Blueprint $table) {
            // Hapus foreign key dan kolom yang salah
            $table->dropForeign(['fashion_id']);
            $table->dropColumn('fashion_id');

            // Tambahkan kolom yang benar
            $table->foreignId('electronic_id')->constrained()->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('electronic_images', function (Blueprint $table) {
            $table->dropForeign(['electronic_id']);
            $table->dropColumn('electronic_id');

            $table->foreignId('fashion_id')->constrained()->onDelete('cascade');
        });
    }
}

