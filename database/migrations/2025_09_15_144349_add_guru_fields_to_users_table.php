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
   Schema::table('users', function (Blueprint $table) {
    if (!Schema::hasColumn('users', 'nip')) {
        $table->string('nip')->nullable()->unique();
    }

    if (!Schema::hasColumn('users', 'mapel')) {
        $table->string('mapel')->nullable();
    }

    if (!Schema::hasColumn('users', 'tanggal_lahir')) {
        $table->date('tanggal_lahir')->nullable();
    }

    if (!Schema::hasColumn('users', 'alamat')) {
        $table->string('alamat')->nullable();
    }

    if (!Schema::hasColumn('users', 'no_hp')) {
        $table->string('no_hp')->nullable();
    }

    if (!Schema::hasColumn('users', 'status')) {
        $table->enum('status', ['pending', 'approved'])->default('pending');
    }
});

}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
