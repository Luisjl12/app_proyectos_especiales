<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('planteles', function (Blueprint $table) {
            $table->id();
            $table->string('cct', 10)->unique();
            $table->string('nombre_escuela'); 
            $table->foreignId('turno_id')
                  ->constrained('turnos')
                  ->restrictOnDelete();
            $table->foreignId('nivel_educativo_id')
                  ->constrained('niveles_educativos')
                  ->restrictOnDelete();
            $table->foreignId('sostenimiento_id')
                  ->constrained('sostenimientos')
                  ->restrictOnDelete();
            $table->string('detalle_Calle_numero')->nullable();
            $table->string('telefono_plantel', 20)->nullable();
            $table->string('correo_electronico')->nullable(); 
            $table->decimal('latitud', 10, 8)->nullable();
            $table->decimal('longitud', 11, 8)->nullable();
            $table->foreignId('municipio_id')
                  ->constrained('municipios')
                  ->restrictOnDelete();
            $table->foreignId('localidad_id')
                  ->constrained('localidades')
                  ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planteles');
    }
};
