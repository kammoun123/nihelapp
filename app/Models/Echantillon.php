<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Echantillon extends Model
{
    protected $table = 'echantillons';

    protected $fillable = [
        'client_id',
        'code_produit',
        'designation',
        'date',
        'quantite',
        'prix_unitaire',
        'montant_htva',
    ];

    protected $casts = [
        'date' => 'date',
        'quantite' => 'float',
        'prix_unitaire' => 'float',
        'montant_htva' => 'float',
    ];

    /**
     * Relation avec le client (BPR).
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relation avec le produit via le champ code_produit.
     */
    public function produit()
    {
        return $this->belongsTo(Produit::class, 'code_produit', 'code_produit');
    }
}
