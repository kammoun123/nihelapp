<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('echantillons', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers clients
            $table->foreignId('client_id')
                ->constrained('clients')
                ->onDelete('cascade');

            // Code du produit (clé étrangère)
            $table->string('code_produit');
            
            // Autres champs
            $table->string('designation');
            $table->date('date');
            $table->decimal('quantite', 10, 2);
            $table->decimal('prix_unitaire', 10, 3);
            $table->decimal('montant_htva', 12, 3);

            $table->timestamps();

            // Définir la relation avec la table produits (via code_produit)
            $table->foreign('code_produit')
                ->references('code_produit')
                ->on('produits')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('echantillons');
    }
};
