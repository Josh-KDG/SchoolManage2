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
}
