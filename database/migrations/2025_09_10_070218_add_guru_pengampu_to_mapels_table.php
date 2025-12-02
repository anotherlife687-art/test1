<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('mapels', function (Blueprint $table) {
        $table->string('guru_pengampu')->after('nama_mapel');
    });
}

public function down(): void
{
    Schema::table('mapels', function (Blueprint $table) {
        $table->dropColumn('guru_pengampu');
    });
}

};
