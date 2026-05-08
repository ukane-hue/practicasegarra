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
        // Afegir camp 'fixada' a la taula diapositives
        Schema::table('diapositives', function (Blueprint $table) {
            $table->boolean('fixada')->default(false)->after('activa');
        });

        // Afegir camp 'ordre_contingut' a la taula pantalles
        Schema::table('pantalles', function (Blueprint $table) {
            $table->enum('ordre_contingut', ['manual_primer', 'web_primer'])->default('web_primer')->after('bloquejada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diapositives', function (Blueprint $table) {
            $table->dropColumn('fixada');
        });

        Schema::table('pantalles', function (Blueprint $table) {
            $table->dropColumn('ordre_contingut');
        });
    }
};
