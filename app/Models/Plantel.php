<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plantel extends Model
{
    protected $table  =  'planteles'; 

    protected $fillable = [
        'cct', 
        'nombre_escuela', 
        'turno_id', 
        'nivel_educativo_id',
        'sostenimiento_id', 
        'detalle_calle_numero',
        'telefono_plantel',
        'correo_electronico',
        'latitud',
        'longitud', 
        'municipio_id',
        'localidad_id', 
    ];

    protected $casts = [
        'latitud'=>'decimal:8',
        'longitud'=>'decimal:8',
    ]; 

    public function turno(): BelongsTo
    {
        return $this->belongsTo(Turno::class);
    }

    public function nivelEducativo(): BelongsTo
    {
        return $this->belongsTo(NivelEducativo::class);
    }

    public function sostenimiento(): BelongsTo
    {
        return $this->belongsTo(Sostenimiento::class);
    }

    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class);
    }

    public function localidad(): BelongsTo
    {
        return $this->belongsTo(Localidad::class);
    }
}
