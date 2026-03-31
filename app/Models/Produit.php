<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = [
        'code_produit',
        'designation',
        'prix_unitaire',
        'cout_pmp',
        'code_barre',
    ];

    /**
     * Si tu veux récupérer tous les échantillons liés à ce produit
     */
    public function echantillons()
    {
        return $this->hasMany(Echantillon::class, 'code_produit', 'code_produit');
    }
}
