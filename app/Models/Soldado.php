<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldado extends Model
{
    use HasFactory;
    public function compañia(){
        return $this->hasOne(Compañia::class);
    }
     public function cuartel(){
        return $this->hasOne(Cuartel::class);
    }
     public function cuerpo(){
        return $this->hasOne(Cuerpo::class);
    }
    public function servicio(){
        return $this->belongsToMany(Servicio::class);
    }
}

