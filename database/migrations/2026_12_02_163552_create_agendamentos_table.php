<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contratante_id')->constrained()->cascadeOnDelete();
            $table->date('data_evento')->unique();
            $table->time('horario');
            $table->string('status', 20)->default('pendente');
            $table->decimal('valor_total', 10, 2)->default(0);
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
