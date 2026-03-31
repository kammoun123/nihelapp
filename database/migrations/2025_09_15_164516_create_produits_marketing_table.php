<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProduitsMarketingTable extends Migration
{
    public function up()
    {
        Schema::create('produits_marketing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->string('code_produit');
            $table->string('designation');
            $table->date('date');
            $table->decimal('quantite', 10, 2)->default(0);
            $table->decimal('cout_pmp', 10, 3)->default(0);    // colonne cout_pmp corrigée
            $table->decimal('cout_total', 14, 3)->default(0);
            $table->timestamps();
            
            // Optionnel : index sur code_produit si besoin
            $table->index('code_produit');
        });
    }

    public function down()
    {
        Schema::dropIfExists('produits_marketing');
    }
}
