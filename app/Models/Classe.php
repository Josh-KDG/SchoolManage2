<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\YearId;

class Classe extends Model
{
    

    public function yearId(){
        return $this->belongsTo(YearId::class);
    }
    public function eleves(){
        return $this->hasMany(Eleve::class);
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'class_module');
    }

    public function enseignants()
    {
        return $this->belongsToMany(Enseignant::class, 'class_enseignant');
    }


}
