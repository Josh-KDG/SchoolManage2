<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    Protected $fillable = [
        'Birthday',
        'Sexe'
    ];

    protected $cast = [
        'Birthday' => 'date',
    ];

    const Sexe = ['Masculin', 'Feminin'];

    public function users(){
        return $this ->belongsTo(User::class);
    }
    public function classes(){
        return $this ->belongsTo(Classe::class);
    }
}
