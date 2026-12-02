<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProdutoRequest extends FormRequest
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
            'tipo' => ['required', 'string', Rule::in(['produto'])],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'preco' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', Rule::in(['disponivel', 'indisponivel'])],
            'estoque' => ['required', 'integer', 'min:0'],
        ];
    }
}
