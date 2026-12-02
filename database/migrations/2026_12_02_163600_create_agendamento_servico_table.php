<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamento_servico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agendamento_id')->constrained()->cascadeOnDelete();
            $table->foreignId('servico_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantidade');
            $table->decimal('preco_unitario', 10, 2);
            $table->timestamps();

            $table->unique(['agendamento_id', 'servico_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamento_servico');
    }
};
