<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            // tambahkan kolom mapel_id jika belum ada
            if (!Schema::hasColumn('nilais', 'mapel_id')) {
                $table->unsignedBigInteger('mapel_id')->after('siswa_id')->nullable();
                $table->foreign('mapel_id')->references('id')->on('mapels')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropForeign(['mapel_id']);
            $table->dropColumn('mapel_id');
        });
    }
};
