<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntreprisesTable extends Migration
{
    public function up()
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('adresse');
            $table->text('politique')->nullable(); // Texte pour la politique, peut être nul
            $table->text('description')->nullable(); // Texte pour la description, peut être nul
            $table->string('ville');
            $table->string('logo')->nullable(); // Peut être nul si aucun fichier téléchargé
            $table->string('slogan')->nullable(); // Peut être nul
            $table->string('email');
            $table->string('contact');
            $table->timestamps(); // created_at et updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('entreprises');
    }
}
