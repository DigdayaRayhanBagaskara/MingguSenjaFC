<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeamPosisiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('team_posisi', function (Blueprint $table) {
            $table->integer('id_team_posisi');
            $table->string('team1_p001')->nullable();
            $table->string('team1_p002')->nullable();
            $table->string('team1_p003')->nullable();
            $table->string('team1_p004')->nullable();
            $table->string('team1_p005')->nullable();
            $table->string('team1_p006')->nullable();
            $table->string('team1_p007')->nullable();
            $table->string('team1_p008')->nullable();
            $table->string('team1_p009')->nullable();
            $table->string('team1_p010')->nullable();
            $table->string('team1_p011')->nullable();
            $table->string('team2_p001')->nullable();
            $table->string('team2_p002')->nullable();
            $table->string('team2_p003')->nullable();
            $table->string('team2_p004')->nullable();
            $table->string('team2_p005')->nullable();
            $table->string('team2_p006')->nullable();
            $table->string('team2_p007')->nullable();
            $table->string('team2_p008')->nullable();
            $table->string('team2_p009')->nullable();
            $table->string('team2_p010')->nullable();
            $table->string('team2_p011')->nullable();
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
        Schema::dropIfExists('team_posisi');
    }
}
