<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserGiftRequest extends FormRequest
{
  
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
        'itens' => ['required', 'array','min:1'],
        'itens.*.gift_item_id' =>[
            'required',
            'integer',
            'distinct',
            'exists:gift_items,id'
        ],
        'itens.*.quantity' => [
            'required',
            'integer',
            'min:1',
            'max:value of:itens.*.gift_item_id'
        ],
        ];
    }
    public function messages(): array
    {
        return [
            'itens.required' => 'O campo itens é obrigatório.',
            'itens.array' => 'O campo itens deve ser um array.',
            'itens.min' => 'O campo itens deve conter pelo menos 1 item.',
            'itens.*.gift_item_id.required' => 'O campo gift_item_id é obrigatório.',
            'itens.*.gift_item_id.integer' => 'O campo gift_item_id deve ser um número inteiro.',
            'itens.*.gift_item_id.distinct' => 'O campo gift_item_id deve ser único.',
            'itens.*.gift_item_id.exists' => 'O gift_item_id selecionado não existe.',
            'itens.*.quantity.required' => 'O campo quantity é obrigatório.',
            'itens.*.quantity.integer' => 'O campo quantity deve ser um número inteiro.',
            'itens.*.quantity.min' => 'O campo quantity deve ser no mínimo 1.',
            'itens.*.quantity.max' => 'A quantidade de itens excede o valor disponível para o gift_item_id correspondente.',
        ];
    }
}