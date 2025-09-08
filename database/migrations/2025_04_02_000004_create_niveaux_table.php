<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNiveauxTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('niveaux', function (Blueprint $table) {
        $table->id(); // ID du niveau
        $table->string('nom'); // Nom du niveau, ex : "Licence", "Master"
        $table->text('description')->nullable(); // Description facultative
        $table->timestamps(); // Horodatage
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('niveaux');
    }
}
