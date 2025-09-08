<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUtilisateursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('utilisateurs', function (Blueprint $table) {
        $table->id();
        $table->string('nom'); // Nom de l'utilisateur
        $table->string('role'); // Rôle de l'utilisateur (exemple : "admin", "user", etc.)
        // $table->unsignedBigInteger('offre_id')->nullable(); // Clé étrangère vers offres
        // $table->foreign('offre_id')->references('id')->on('offres')->onDelete('set null');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('utilisateurs');
}
}
