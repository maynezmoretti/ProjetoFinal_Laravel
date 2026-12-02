<?php

namespace App\Models;

use Database\Factories\ContratanteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contratante extends Model
{
    /** @use HasFactory<ContratanteFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'nome',
        'cpf_cnpj',
        'telefone',
        'email',
        'numero_convidados',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'numero_convidados' => 'integer',
        ];
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }
}
