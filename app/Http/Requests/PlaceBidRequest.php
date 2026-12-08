<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaceBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'prize_id' => ['nullable', 'integer', 'exists:prizes,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'prize_id.integer' => 'O prêmio informado é inválido.',
            'prize_id.exists' => 'O prêmio selecionado não existe.',
            'amount.required' => 'Informe o valor do lance.',
            'amount.numeric' => 'O valor do lance deve ser numérico.',
            'amount.gt' => 'O valor do lance deve ser maior que zero.',
        ];
    }
}