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
        Schema::create('pantalles', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('ubicacio');
            $table->text('descripcio')->nullable();
            $table->boolean('activa')->default(true);
            $table->boolean('bloquejada')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pantalles');
    }
};
