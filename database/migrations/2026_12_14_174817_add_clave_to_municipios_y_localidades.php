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
        Schema::table('municipios', function (Blueprint $table) {
            $table->string('clave', 3)->unique()->after('id'); 
        });

        Schema::table('localidades', function(Blueprint $table){
            $table->string('clave', 4)->after('id'); 
            $table->unique(['municipio_id', 'clave']);
            $table->dropUnique(['municipio_id', 'nombre']);
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('localidades', function (Blueprint $table) {
            $table->unique(['municipio_id', 'nombre']);
            $table->dropUnique(['municipio_id', 'clave']);
            $table->dropColumn('clave');
        });

        Schema::table('municipios', function (Blueprint $table) {
            $table->dropUnique(['clave']);
            $table->dropColumn('clave');
        });
    }
};
