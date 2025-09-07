<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeVerifyKeyNullableOnCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // isi migrasi
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('verify_key')->nullable()->change();
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
