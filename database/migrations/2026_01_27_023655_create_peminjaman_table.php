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
        Schema::create('peminjamans', function (Blueprint $table) {

            $table->id();
            $table->string('status')->default('pending'); 
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('alat_id')->constrained()->cascadeOnDelete();
            $table->integer('jumlah');
            $table->date('tanggal_peminjaman');
            $table->date('tanggal_pengembalian');   
            $table->date('tanggal_dikembalikan')->nullable();
            $table->integer('hari_telat')->default(0);
            $table->integer('denda')->default(0);
            $table->timestamps();
        });
    } 

    public function down()
    {
        Schema::dropIfExists('peminjamans');
    }
};
