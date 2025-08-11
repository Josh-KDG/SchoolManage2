<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'class_enseignant');
    }

}
