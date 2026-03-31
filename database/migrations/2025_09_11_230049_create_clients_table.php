<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('bpr');
            $table->string('raison_sociale');
            $table->string('telephone'); // ✅ Correction : cette colonne causait une erreur si absente
            $table->string('adresse');
            $table->string('ville');
            $table->string('gouvernorat');
            $table->date('date_creation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
