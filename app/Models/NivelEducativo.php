<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class NivelEducativo extends Model
{
    protected $table= 'niveles_educativos';

    protected $fillable = ['nombre']; 

    public function planteles(): HasMany
    {
        return $this->hasMany(Plantel::class); 
    }   
}
