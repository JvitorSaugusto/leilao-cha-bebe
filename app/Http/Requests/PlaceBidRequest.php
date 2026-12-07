<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PlaceBidRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'prize_id' => [
                'required',
                'integer',
                'exists:prizes,id',
            ],
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'prize_id.required' => 'O campo prize_id é obrigatório.',
            'prize_id.integer' => 'O campo prize_id deve ser um número inteiro.',
            'prize_id.exists' => 'O prêmio selecionado não existe.',

            'amount.required' => 'O campo amount é obrigatório.',
            'amount.numeric' => 'O campo amount deve ser um número.',
            'amount.gt' => 'O campo amount deve ser maior que zero.',
            'amount.decimal' => 'O campo amount deve ter no máximo duas casas decimais.',
        ];
    }
}