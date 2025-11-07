<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    use HasFactory;

    protected $fillable = [
        'employe_id',
        'date_presence',
        'heure_arrivee',
        'heure_depart',
        'statut',
        'observation',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}