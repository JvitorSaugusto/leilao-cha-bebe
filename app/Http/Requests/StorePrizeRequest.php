<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePrizeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['string', 'requered', 'min:3', 'max:250'],
            'initial_value' => ['requered','float', 'min:1'],
            'photo_path' => ['required', 'string', 'mimes:jpeg,png,jpg,webp', 'max:2000'],
            'display_order' => ['required', 'integer', 'min:1'],
            'status' => ['string','nullable','in:pending,active,finished'],
            'winner_id' => ['nullable','integer', 'exists:user,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do prêmio é obrigatório.',
            'name.string'   => 'O nome do prêmio deve ser um texto válido.',
            'name.max'      => 'O nome do prêmio não pode ter mais de 255 caracteres.',
            'initial_value.required' => 'O valor inicial do lance é obrigatório.',
            'initial_value.numeric'  => 'O valor inicial deve ser um número válido.',
            'initial_value.min'      => 'O valor inicial não pode ser negativo.',
            'photo_path.required' => 'A foto do prêmio é obrigatória.',
            'photo_path.image'    => 'O arquivo enviado deve ser uma imagem.',
            'photo_path.mimes'    => 'A foto deve estar no formato: JPG, JPEG, PNG ou WEBP.',
            'photo_path.max'      => 'A foto não pode ultrapassar 2MB.',
            'display_order.required' => 'A ordem de exibição é obrigatória.',
            'display_order.integer'  => 'A ordem de exibição deve ser um número inteiro.',
            'display_order.min'      => 'A ordem de exibição deve ser no mínimo 1.',
        ];
    }
}
