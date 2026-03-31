<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitePromotrice extends Model
{
    protected $fillable = [
        'date',
        'code_promotrice',
        'nom',
        'prenom',
        'client_id',
        'heures',
        'tarif',
        'total',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
