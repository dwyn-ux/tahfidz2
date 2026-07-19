<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateZiyadahReadingDepositsTable extends Migration
{
    public function up()
    {
        Schema::create('tbl_ziyadah_reading_deposits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('surah_begin_id');
            $table->unsignedInteger('ayat_begin');
            $table->unsignedBigInteger('surah_end_id');
            $table->unsignedInteger('ayat_end');
            $table->dateTime('memorization_submitted_at')->nullable();
            $table->timestamps();

            $table->foreign('siswa_id')->references('id')->on('tbl_siswa')->onDelete('cascade');
            $table->foreign('surah_begin_id')->references('id')->on('tbl_surah')->onDelete('restrict');
            $table->foreign('surah_end_id')->references('id')->on('tbl_surah')->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbl_ziyadah_reading_deposits');
    }
}