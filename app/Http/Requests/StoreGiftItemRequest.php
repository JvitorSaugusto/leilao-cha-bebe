<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGiftItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'virtual_value' => ['required', 'numeric', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do item do chá é obrigatório.',
            'name.string' => 'O nome do item deve ser um texto válido.',
            'name.min' => 'O nome do item deve ter pelo menos 2 caracteres.',
            'name.max' => 'O nome do item não pode ter mais de 255 caracteres.',
            'virtual_value.required' => 'O valor em Coins é obrigatório.',
            'virtual_value.numeric' => 'O valor em Coins deve ser numérico.',
            'virtual_value.min' => 'O valor em Coins deve ser de pelo menos 1.',
        ];
    }
}