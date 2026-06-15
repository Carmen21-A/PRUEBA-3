<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('bitacora', function (Blueprint $table) {
        $table->id('codigo');
        $table->string('accion', 100);
        $table->timestamp('fecha_hora');
        $table->string('ip_origen', 50);
        $table->foreignId('id_persona')->constrained('persona', 'id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitacora');
    }
};
