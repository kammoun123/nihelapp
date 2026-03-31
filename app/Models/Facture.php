<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'sens', 'devise', 'date_facture', 'date_achat',
        'mht', 'mht_net', 'rh', 'remise_PROMO', 'remise_speciale',
        'promo_gms', 'escompte'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
