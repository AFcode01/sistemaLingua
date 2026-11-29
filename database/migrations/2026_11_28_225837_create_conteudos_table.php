<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conteudos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('idioma_id')
                ->constrained('idiomas')
                ->restrictOnDelete();

            $table->string('tipo', 30);
            $table->string('texto', 255);
            $table->string('transcricao_fonetica', 255)->nullable();
            $table->text('explicacao')->nullable();
            $table->string('imagem')->nullable();
            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->index(['idioma_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conteudos');
    }
};