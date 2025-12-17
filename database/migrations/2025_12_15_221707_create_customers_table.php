<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('id_cliente')->unique();
            $table->string('nombre');
            $table->decimal('total_compra', 12, 2)->default(0);
            $table->decimal('puntos_acumulados', 12, 2)->default(0);
            $table->decimal('puntos_reclamados', 12, 2)->default(0);
            $table->decimal('total_puntos', 12, 2)->default(0);
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
