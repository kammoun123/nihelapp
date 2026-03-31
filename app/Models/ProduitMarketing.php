<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProduitMarketing extends Model
{
    use HasFactory;

    protected $table = 'produits_marketing';

    protected $fillable = [
        'client_id',
        'date',
        'code_produit',
        'designation',
        'quantite',
        'cout_pmp',
        'cout_total',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
    