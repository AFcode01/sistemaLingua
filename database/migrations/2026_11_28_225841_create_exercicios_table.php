<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercicios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('licao_id')
                ->constrained('licoes')
                ->cascadeOnDelete();

            $table->string('tipo', 50);
            $table->text('instrucao');
            $table->integer('ordem')->default(1);
            $table->integer('xp_recompensa')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercicios');
    }
};