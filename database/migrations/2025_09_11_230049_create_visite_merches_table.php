<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
      public function up(): void
    {
       Schema::create('visite_merches', function (Blueprint $table) {
    $table->id();
    $table->date('date');
    $table->string('code_merch');
    $table->string('nom');
    $table->string('prenom');
    $table->string('cin');
    $table->string('telephone');
    $table->foreignId('client_id')->constrained()->onDelete('cascade');
    $table->integer('heures');
    $table->decimal('tarif', 8, 2);
    $table->decimal('total', 8, 2)->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::dropIfExists('visite_merches');
    }
};
