<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtudiantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    if (!Schema::hasTable('etudiants')) {
    Schema::create('etudiants', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->date('datenaissance'); // Date de naissance
        $table->string('adress'); // Adresse
        $table->string('contact'); // Contact (email ou téléphone)
        $table->foreignId('filiere_id')->constrained('filieres'); // Relation avec la table filieres
        $table->timestamps();
    });
  }
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('etudiants');
    }
}
