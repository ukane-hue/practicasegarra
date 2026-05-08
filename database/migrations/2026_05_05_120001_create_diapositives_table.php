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
        Schema::create('diapositives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pantalla_id')->constrained('pantalles')->onDelete('cascade');
            $table->string('titol');
            $table->text('contingut')->nullable();
            $table->string('imatge_url')->nullable();
            $table->enum('tipus', ['manual', 'rss', 'api'])->default('manual');
            $table->string('font_url')->nullable();
            $table->integer('ordre')->default(0);
            $table->integer('duracio')->default(10); // segons
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diapositives');
    }
};
