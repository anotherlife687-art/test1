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
    Schema::table('mapels', function (Blueprint $table) {
        $table->dropColumn('slug');
        $table->string('durasi')->nullable();
    });
}

public function down()
{
    Schema::table('mapels', function (Blueprint $table) {
        $table->dropColumn('durasi');
        $table->string('slug')->unique();
    });
}

};
