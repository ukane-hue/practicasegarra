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
        Schema::table('llibres', function (Blueprint $table) {
            $table->string('genere')->nullable()->after('any_publicacio');
            $table->decimal('preu', 8, 2)->nullable()->after('genere');
            $table->integer('stock')->nullable()->after('preu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('llibres', function (Blueprint $table) {
            $table->dropColumn(['genere', 'preu', 'stock']);
        });
    }
};
