<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Stage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('filieres', function (Blueprint $table) {
            // Ajout de la colonne si elle n'existe pas déjà
            if (!Schema::hasColumn('filieres', 'etablissement_id')) {
                $table->unsignedBigInteger('etablissement_id')->after('description');
                $table->foreign('etablissement_id')->references('id')->on('etablissements')->onDelete('cascade')->default(1);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('filieres', function (Blueprint $table) {
            $table->dropForeign(['etablissement_id']); // Supprime la contrainte
            $table->dropColumn('etablissement_id');    // Supprime la colonne
        });
    }
}