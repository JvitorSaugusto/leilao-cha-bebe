<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePrizeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'starting_bid' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'bid_increment' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo name é obrigatório.',
            'name.string' => 'O campo name deve ser uma string.',
            'name.max' => 'O campo name não pode ter mais de 255 caracteres.',

            'description.string' => 'O campo description deve ser uma string.',

            'image.image' => 'O campo image deve ser uma imagem.',
            'image.max' => 'O campo image não pode ter mais de 2MB.',

            'starting_bid.required' => 'O campo starting_bid é obrigatório.',
            'starting_bid.numeric' => 'O campo starting_bid deve ser um número.',
            'starting_bid.gt' => 'O campo starting_bid deve ser maior que zero.',
            'starting_bid.decimal' => 'O campo starting_bid deve ter até duas casas decimais.',

            'bid_increment.required' => 'O campo bid_increment é obrigatório.',
            'bid_increment.numeric' => 'O campo bid_increment deve ser um número.',
            'bid_increment.gt' => 'O campo bid_increment deve ser maior que zero.',
            'bid_increment.decimal' => 'O campo bid_increment deve ter até duas casas decimais.',
        ];
    }
}