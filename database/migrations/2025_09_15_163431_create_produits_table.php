<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProduitsTable extends Migration
{
    public function up()
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('code_produit')->unique(); // Clé unique pour la FK
            $table->string('designation');
            $table->decimal('prix_unitaire', 12, 2)->default(0);
            $table->decimal('cout_pmp', 12, 2)->nullable();
            $table->string('code_barre')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produits');
    }
}
