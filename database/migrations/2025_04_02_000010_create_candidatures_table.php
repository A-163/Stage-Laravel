<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidaturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    if (!Schema::hasTable('candidatures')) {
    Schema::create('candidatures', function (Blueprint $table) {
        $table->id(); // ID unique
        $table->date('dateducandidat'); // Date du candidat
        $table->string('statut')->default('En attente'); // Statut avec une valeur par défaut
        $table->foreignId('offre_id')->constrained('offres')->onDelete('cascade'); // Lien avec la table Offres
        $table->unsignedBigInteger('etudiant_id');
        $table->foreign('etudiant_id')->references('id')->on('etudiants')->onDelete('cascade');        
        $table->timestamps(); // Champs created_at et updated_at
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
        Schema::dropIfExists('candidatures');
    }
}
