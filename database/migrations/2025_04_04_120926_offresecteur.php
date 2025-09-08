<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Offresecteur extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('offres', function (Blueprint $table) {
        $table->unsignedBigInteger('secteur_id')->default(1);
        $table->foreign('secteur_id')->references('id')->on('secteurs')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('offres', function (Blueprint $table) {
        $table->dropForeign(['secteur_id']);
        $table->dropColumn('secteur_id');
    });
}
}
