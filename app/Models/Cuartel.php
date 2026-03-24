<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuartel extends Model
{
    use HasFactory;
    public function soldado(){
        return $this->belongsTo(Soldado::class);
    }
    public function compañia(){
        return $this->belongsToMany(Compañia::class);
    }
}


