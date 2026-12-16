<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Municipio extends Model
{
    protected $fillable=['clave', 'nombre']; 

    public function localidades(): HasMany
    {
        return $this->hasMany(Localidad::class);
    }

    public function planteles(): HasMany
    {
        return $this->hasMany(Plantel::class);
    }
}
