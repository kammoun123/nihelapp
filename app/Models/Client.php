<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'bpr',
        'raison_sociale',
        'telephone',
        'adresse',
        'ville',
        'gouvernorat',
        'date_creation',
    ];

    protected $casts = [
        'date_creation' => 'date',
    ];
}
