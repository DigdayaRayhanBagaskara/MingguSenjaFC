<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartisipasiMemberTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partisipasi_member', function (Blueprint $table) {
            $table->id('id_partisipasi');
            $table->date('tanggal_partisipasi');
            $table->string('hari_partisipasi', 10);
            $table->time('waktu_partisipasi');
            $table->string('username');
            $table->string('metode_pembayaran',100);
            $table->integer('nominal_pembayaran');
            $table->string('bukti_pembayaran',255);
            $table->integer('gold');
            $table->integer('silver');
            $table->integer('jumlah_token');
            $table->enum('status_pembayaran', ['diproses','diterima','ditolak'])->default('diproses');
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
        Schema::dropIfExists('partisipasi_member');
    }
}
