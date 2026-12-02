<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Servico;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = ['Salão', 'Buffet', 'Decoração', 'Som e Iluminação', 'Doces e Lembranças'];

        foreach ($categorias as $nome) {
            Categoria::query()->firstOrCreate(
                ['slug' => Str::slug($nome)],
                ['nome' => $nome],
            );
        }

        $map = Categoria::query()->pluck('id', 'slug');

        Servico::query()->updateOrCreate(
            ['nome' => 'Locação do salão'],
            [
                'descricao' => 'Espaço completo para realização de eventos.',
                'tipo' => 'servico',
                'categoria_id' => $map['salao'],
                'preco' => 3500.00,
                'status' => 'disponivel',
                'duracao_minutos' => 480,
            ],
        );

        Servico::query()->updateOrCreate(
            ['nome' => 'Buffet completo'],
            [
                'descricao' => 'Cardápio completo para convidados do evento.',
                'tipo' => 'servico',
                'categoria_id' => $map['buffet'],
                'preco' => 120.00,
                'status' => 'disponivel',
                'duracao_minutos' => 300,
            ],
        );

        Servico::query()->updateOrCreate(
            ['nome' => 'Decoração temática'],
            [
                'descricao' => 'Decoração personalizada conforme o tema do evento.',
                'tipo' => 'servico',
                'categoria_id' => $map['decoracao'],
                'preco' => 1800.00,
                'status' => 'disponivel',
                'duracao_minutos' => 240,
            ],
        );

        Servico::query()->updateOrCreate(
            ['nome' => 'Som/iluminação'],
            [
                'descricao' => 'Pacote de som e iluminação profissional.',
                'tipo' => 'servico',
                'categoria_id' => $map['som-e-iluminacao'],
                'preco' => 1500.00,
                'status' => 'disponivel',
                'duracao_minutos' => 360,
            ],
        );

        Produto::query()->updateOrCreate(
            ['nome' => 'Doces e lembranças'],
            [
                'descricao' => 'Kit de doces e lembranças para convidados.',
                'tipo' => 'produto',
                'categoria_id' => $map['doces-e-lembrancas'],
                'preco' => 15.00,
                'status' => 'disponivel',
                'estoque' => 500,
            ],
        );
    }
}
