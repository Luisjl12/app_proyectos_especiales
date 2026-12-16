<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Localidad extends Model
{
    protected $table='localidades'; 
    protected $fillable=['clave','nombre', 'municipio_id']; 

    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::Class); 
    }

    public function planteles(): HasMany
    {
        return $this->hasMany(Plantel::class); 
    }
}
 