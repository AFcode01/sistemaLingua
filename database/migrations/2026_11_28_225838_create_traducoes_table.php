<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('traducoes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conteudo_id')
                ->constrained('conteudos')
                ->cascadeOnDelete();

            $table->foreignId('idioma_destino_id')
                ->constrained('idiomas')
                ->restrictOnDelete();

            $table->string('texto', 255);
            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->index(['conteudo_id', 'idioma_destino_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('traducoes');
    }
};