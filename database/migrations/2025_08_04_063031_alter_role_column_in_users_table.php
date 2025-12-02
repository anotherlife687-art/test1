<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('role', 25)->change(); // ubah jadi lebih panjang
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('role', 4)->change(); // restore kalau di-rollback
    });
}


    /**
     * Reverse the migrations.
     */
   
};
