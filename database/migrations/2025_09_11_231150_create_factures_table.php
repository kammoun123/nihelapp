<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->string('sens'); // facture / avoir
            $table->string('devise'); // ex: DT
            $table->date('date_facture');
            $table->date('date_achat');
            $table->decimal('mht', 15, 3);
            $table->decimal('rh', 15, 3)->default(0);
            $table->decimal('remise_PROMO', 15, 3)->default(0);
            $table->decimal('remise_speciale', 15, 3)->default(0);
            $table->decimal('promo_gms', 15, 3)->default(0);
            $table->decimal('escompte', 15, 3)->default(0);
            $table->decimal('mht_net', 15, 3)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
