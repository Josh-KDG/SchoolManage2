<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intendant extends Model
{
    Protected $fillable =[
        'Bureau'
    ];

    public function users(){
        return $this->belongsTo(user::class);
    }
}
