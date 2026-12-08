<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGiftItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:200'],
            'virtual_value' => ['required', 'numeric', 'min:1', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do item.',
            'name.string' => 'O nome do item deve ser um texto válido.',
            'name.min' => 'O nome do item deve ter pelo menos 2 caracteres.',
            'name.max' => 'O nome do item deve ter no máximo 200 caracteres.',
            'virtual_value.required' => 'Informe o valor em Coins.',
            'virtual_value.numeric' => 'O valor em Coins deve ser numérico.',
            'virtual_value.min' => 'O valor em Coins deve ser maior que zero.',
            'virtual_value.max' => 'O valor em Coins deve ser no máximo 9999.',
        ];
    }
}