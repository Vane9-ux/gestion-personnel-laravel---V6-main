<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gestionnaire extends Model
{
    use HasFactory;
    
    protected $fillable =[
        'prenom',
        'nom',
        'email',
        'date_embauche',
        'entreprise_id',
    ];
    //
}
