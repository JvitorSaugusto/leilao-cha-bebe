<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserGiftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.id' => ['required', 'integer', 'distinct', 'exists:gift_items,id'],
            'itens.*.qtd' => ['required', 'integer', 'min:0', 'max:99'],
        ];
    }

    public function messages(): array
    {
        return [
            'itens.required' => 'Selecione ao menos um item.',
            'itens.array' => 'Formato inválido para os itens.',
            'itens.min' => 'Informe pelo menos um item do chá.',
            'itens.*.id.required' => 'O identificador do item é obrigatório.',
            'itens.*.id.integer' => 'O identificador do item é inválido.',
            'itens.*.id.distinct' => 'Há itens duplicados na lista.',
            'itens.*.id.exists' => 'Um dos itens selecionados não existe.',
            'itens.*.qtd.required' => 'Informe a quantidade do item.',
            'itens.*.qtd.integer' => 'A quantidade deve ser um número inteiro.',
            'itens.*.qtd.min' => 'A quantidade não pode ser negativa.',
            'itens.*.qtd.max' => 'A quantidade máxima por item é 99.',
        ];
    }
}