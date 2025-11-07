<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $casts = [
    'date_embauche' => 'datetime',
];

    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'telephone',
        'adresse',
        'date_naissance',
        'date_embauche',
        'entreprise_id',
        'service_id',
        'poste_id',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
    public function service()
{
    return $this->belongsTo(Service::class);
}
public function poste()
{
    return $this->belongsTo(Poste::class);
}

public function presence()
{
    return $this->hasMany(Presence::class);
}
}