<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Turno extends Model
{
    protected $fillable = ['nombre']; 

    public function planteles(): HasMany
    {
        return $this->hasMany(Plantel::class); 
    }
}
