<?php

namespace App\Http\Requests;

use App\Enums\StatusAgendamento;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateAgendamentoRequest extends FormRequest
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
        $agendamento = $this->route('agendamento');
        $agendamentoId = $agendamento?->id;

        return [
            'contratante_id' => ['required', 'exists:contratantes,id'],
            'data_evento' => ['required', 'date', Rule::unique('agendamentos', 'data_evento')->ignore($agendamentoId)],
            'horario' => ['required', 'date_format:H:i'],
            'status' => ['required', new Enum(StatusAgendamento::class)],
            'produtos' => ['nullable', 'array'],
            'produtos.*.id' => ['required_with:produtos', 'exists:produtos,id'],
            'produtos.*.quantidade' => ['required_with:produtos', 'integer', 'min:1'],
            'servicos' => ['nullable', 'array'],
            'servicos.*.id' => ['required_with:servicos', 'exists:servicos,id'],
            'servicos.*.quantidade' => ['required_with:servicos', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'data_evento.unique' => 'Já existe um agendamento para essa data.',
        ];
    }
}
