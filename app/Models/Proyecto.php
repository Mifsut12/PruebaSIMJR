<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    public function tareas(){
        return $this->hasMany(Tarea::class);
    }

    public function users(){
        return $this->belongsTo(User::class);
    }
}
