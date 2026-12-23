<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('competition_id')->nullable();
            $table->string('teamone');
            $table->string('teamone_image');
            $table->string('teamtwo');
            $table->string('teamtwo_image');
            $table->string('date_match');
            $table->string('hour_match');
            $table->string('location');
            $table->string('price')->default('gratuit')->nullable();
            $table->bigInteger('create_timestamp');
            $table->bigInteger('matchday_timestamp');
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
        Schema::dropIfExists('matches');
    }
}
