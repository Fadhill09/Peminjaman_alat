<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {

            // 🔥 hapus foreign key dulu
            $table->dropForeign(['alat_id']);

            // 🔥 baru hapus kolom
            $table->dropColumn('alat_id');
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {

            $table->foreignId('alat_id')->nullable();

            $table->foreign('alat_id')
                ->references('id')
                ->on('alats')
                ->onDelete('cascade');
        });
    }
};