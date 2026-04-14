<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_peminjamans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peminjaman_id');

            $table->foreign('peminjaman_id')
                ->references('id')
                ->on('peminjamans') // 🔥 paksa nama tabel bener
                ->onDelete('cascade');
            $table->foreignId('alat_id')->constrained()->cascadeOnDelete();

            $table->integer('jumlah');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjamans');
    }
};
