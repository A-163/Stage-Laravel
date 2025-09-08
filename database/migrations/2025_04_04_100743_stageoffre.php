<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Stageoffre extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('offres', function (Blueprint $table) {
        //$table->unsignedBigInteger('typestage_id')->default(1);
        $table->foreignId('typestage_id')->nullable()->constrained('type_stages')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('offres', function (Blueprint $table) {
        //$table->dropForeign(['typestage_id']);
        //$table->dropColumn('typestage_id');
    });
}
}
