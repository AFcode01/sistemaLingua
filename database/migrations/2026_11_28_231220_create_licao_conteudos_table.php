<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licao_conteudos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('licao_id')
                ->constrained('licoes')
                ->cascadeOnDelete();

            $table->foreignId('conteudo_id')
                ->constrained('conteudos')
                ->cascadeOnDelete();

            $table->integer('ordem')->default(1);

            $table->timestamps();

            $table->unique(['licao_id', 'conteudo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licao_conteudos');
    }
};