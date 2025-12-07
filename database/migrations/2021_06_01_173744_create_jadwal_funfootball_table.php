<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalFunfootballTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jadwal_funfootball', function (Blueprint $table) {
            $table->id('id_pertandingan');
            $table->date('tanggal');
            $table->time('waktu');
            $table->string('nama_lapangan', 50);
            $table->integer('id_team_posisi');
            $table->string('nama_team_1');
            $table->string('nama_team_2');
            $table->string('durasi_pertandingan', 10);
            $table->string('nama_wasit', 50);
            $table->time('waktu_babak1');
            $table->string('status_babak1', 20);
            $table->time('waktu_babak2');
            $table->string('status_babak2', 20);
            $table->string('status_pertandingan', 20)->default('belum');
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
        Schema::dropIfExists('jadwal_funfootball');
    }
}
