<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKuisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('kuis', function (Blueprint $table) {
        $table->id();

        // 1. Jadwal: Gunakan BigInteger (karena error saat pakai Integer)
        $table->unsignedBigInteger('jadwal_id');
        $table->foreign('jadwal_id')->references('id')->on('jadwals')->onDelete('cascade');

        // 2. Dosen: Gunakan Integer (karena error saat pakai BigInteger)
        $table->unsignedInteger('dosen_id');
        $table->foreign('dosen_id')->references('id')->on('dosens')->onDelete('cascade');

        $table->string('judul');
        $table->text('deskripsi')->nullable();
        $table->dateTime('waktu_mulai');
        $table->dateTime('waktu_selesai');
        $table->integer('durasi_menit'); 
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kuis');
    }
}
