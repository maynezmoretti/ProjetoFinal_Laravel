<?php

namespace App\Models;

use App\Enums\StatusAgendamento;
use Database\Factories\AgendamentoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agendamento extends Model
{
    /** @use HasFactory<AgendamentoFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'contratante_id',
        'data_evento',
        'horario',
        'status',
        'valor_total',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'data_evento' => 'date',
            'valor_total' => 'decimal:2',
            'status' => StatusAgendamento::class,
        ];
    }

    public function contratante(): BelongsTo
    {
        return $this->belongsTo(Contratante::class);
    }

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'agendamento_produto')
            ->withPivot(['quantidade', 'preco_unitario'])
            ->withTimestamps();
    }

    public function servicos(): BelongsToMany
    {
        return $this->belongsToMany(Servico::class, 'agendamento_servico')
            ->withPivot(['quantidade', 'preco_unitario'])
            ->withTimestamps();
    }

    public function calcularValorTotal(): float
    {
        $total = 0.0;

        foreach ($this->produtos as $produto) {
            $total += (float) $produto->pivot->preco_unitario * (int) $produto->pivot->quantidade;
        }

        foreach ($this->servicos as $servico) {
            $total += (float) $servico->pivot->preco_unitario * (int) $servico->pivot->quantidade;
        }

        $this->valor_total = round($total, 2);

        return (float) $this->valor_total;
    }
}
