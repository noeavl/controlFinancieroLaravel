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
        Schema::create('quincenas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('sueldo', 10, 2);
            $table->decimal('gastado', 10, 2)->default(0);
            $table->decimal('restante', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quincenas');
    }
};
