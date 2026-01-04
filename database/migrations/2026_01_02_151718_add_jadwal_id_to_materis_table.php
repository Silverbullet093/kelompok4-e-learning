<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJadwalIdToMaterisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('materis', function (Blueprint $table) {
        // Menambahkan kolom jadwal_id setelah kolom matkul_id (opsional)
        $table->unsignedBigInteger('jadwal_id')->nullable()->after('matkul_id');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
{
    Schema::table('materis', function (Blueprint $table) {
        $table->dropColumn('jadwal_id');
    });
}
}
