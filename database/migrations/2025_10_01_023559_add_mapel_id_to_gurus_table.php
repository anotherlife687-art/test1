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
        Schema::table('gurus', function (Blueprint $table) {
    $table->unsignedBigInteger('mapel_id')->nullable()->after('nama_lengkap');
    $table->foreign('mapel_id')->references('id')->on('mapels')->onDelete('cascade');
    $table->dropColumn('mapel'); // hapus kolom lama string kalau sudah tidak dipakai
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            //
        });
    }
};
