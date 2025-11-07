<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'entreprise_id',
    ];

    // Un service appartient à une entreprise
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    // Un service a plusieurs employés
    public function employes()
    {
        return $this->hasMany(Employe::class);
    }
}