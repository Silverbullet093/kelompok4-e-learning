<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOptionsToSoalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::table('soals', function (Blueprint $table) {
            // Menambahkan kolom opsi jawaban dan kunci jika belum ada
            if (!Schema::hasColumn('soals', 'a')) {
                $table->string('a')->nullable();
                $table->string('b')->nullable();
                $table->string('c')->nullable();
                $table->string('d')->nullable();
                $table->string('kunci')->nullable(); // Menyimpan 'a', 'b', 'c', atau 'd'
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('soals', function (Blueprint $table) {
            // Menambahkan kolom opsi jawaban dan kunci jika belum ada
            if (!Schema::hasColumn('soals', 'a')) {
                $table->string('a')->nullable();
                $table->string('b')->nullable();
                $table->string('c')->nullable();
                $table->string('d')->nullable();
                $table->string('kunci')->nullable(); // Menyimpan 'a', 'b', 'c', atau 'd'
            }
        });
    }
}
