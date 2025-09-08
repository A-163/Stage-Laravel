<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTypeStagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('type_stages', function (Blueprint $table) {
        $table->id();
        $table->string('nom'); // Nom du type de stage
        $table->integer('duree'); // Durée en jours
        $table->text('description')->nullable(); // Description optionnelle
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('type_stages');
}
}
