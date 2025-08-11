<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Year extends Model
{
    public function classes()
    {
        return $this->hasMany(Classe::class);
    }

}
