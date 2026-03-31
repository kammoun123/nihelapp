<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisiteMerch extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'code_merch', 'nom', 'prenom', 'cin', 'telephone', 'client_id', 'heures', 'tarif', 'total'
    ];

    // Relation avec Client
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // Calcul automatique du total (heures * tarif)
    public function setHeuresAttribute($value)
    {
        $this->attributes['heures'] = $value;
        $this->calculateTotal();
    }

    public function setTarifAttribute($value)
    {
        $this->attributes['tarif'] = $value;
        $this->calculateTotal();
    }

    protected function calculateTotal()
    {
        if (isset($this->attributes['heures']) && isset($this->attributes['tarif'])) {
            $this->attributes['total'] = $this->attributes['heures'] * $this->attributes['tarif'];
        }
    }
}
