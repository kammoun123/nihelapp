<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitePromotricesTable extends Migration
{
    public function up()
    {
        Schema::create('visite_promotrices', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('code_promotrice');
            $table->string('nom');
            $table->string('prenom');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->float('heures');
            $table->float('tarif');
            $table->float('total');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('visite_promotrices');
    }
}
