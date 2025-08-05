<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surveillant extends Model
{
    Protected $fillable =[
        'Bureau'
    ];

    public function users() {
        return $this ->belongsTo(User::class);
    }
}
