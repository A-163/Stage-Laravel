<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFilieresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up():void
    {
        if (!Schema::hasTable('filieres')) {
        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); 
            $table->text('description')->nullable();   
            $table->foreignId('etablissement_id')->nullable()->constrained();
            //$table->unsignedBigInteger('niveau_id');
            $table->foreignId('niveau_id')->nullable()->constrained();
            $table->timestamps();
        });
    }
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down():void
    {
        Schema::dropIfExists('filieres');
    }
}
