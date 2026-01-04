<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSertifikatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sertifikats', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('dosen_id');
        $table->unsignedBigInteger('mahasiswa_id');
        $table->integer('nilai'); // Nilai Angka
        $table->string('status'); // Sangat Kompeten, Kompeten, Belum Kompeten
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
        Schema::dropIfExists('sertifikats');
    }
}
