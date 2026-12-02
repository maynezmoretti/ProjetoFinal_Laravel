<?php

namespace App\Http\Requests;

use App\Rules\CpfCnpjValido;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContratanteRequest extends FormRequest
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
            'cpf_cnpj' => ['required', 'string', 'max:18', new CpfCnpjValido, 'unique:contratantes,cpf_cnpj'],
            'telefone' => ['required', 'string', 'max:20', 'regex:/^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$/'],
            'email' => ['required', 'email', 'max:255', 'unique:contratantes,email'],
            'numero_convidados' => ['required', 'integer', 'min:1'],
        ];
    }
}
