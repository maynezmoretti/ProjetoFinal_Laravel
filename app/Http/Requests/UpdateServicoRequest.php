<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'tipo' => ['required', 'string', Rule::in(['servico'])],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'preco' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', Rule::in(['disponivel', 'indisponivel'])],
            'duracao_minutos' => ['required', 'integer', 'min:0'],
        ];
    }
}
