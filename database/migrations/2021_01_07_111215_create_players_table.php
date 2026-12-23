<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePlayersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->string('bib');
            $table->string('firstname');
            $table->string('lastname');
            $table->string('image');
            $table->string('nationality');
            $table->string('birth_date');
            $table->string('taille');
            $table->string('poids');
            $table->string('position');
            $table->tinyInteger('poste');
            $table->string('matchs_played')->nullable();
            $table->string('goals')->nullable();
            $table->string('red_card')->nullable();
            $table->string('yellow_card')->nullable();
            $table->string('information');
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
        Schema::dropIfExists('players');
    }
}
