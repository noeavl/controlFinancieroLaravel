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
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('quincena_id')->constrained('quincenas')->onDelete('cascade');
            $table->string('concepto');
            $table->string('distribucion');
            $table->decimal('monto', 10, 2);
            $table->enum('tipo', ['Variable', 'Fijo']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};
