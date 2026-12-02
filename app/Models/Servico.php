<?php

namespace App\Models;

use Database\Factories\ServicoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servico extends Model
{
    /** @use HasFactory<ServicoFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'categoria_id',
        'preco',
        'status',
        'duracao_minutos',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'duracao_minutos' => 'integer',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function agendamentos(): BelongsToMany
    {
        return $this->belongsToMany(Agendamento::class, 'agendamento_servico')
            ->withPivot(['quantidade', 'preco_unitario'])
            ->withTimestamps();
    }
}
