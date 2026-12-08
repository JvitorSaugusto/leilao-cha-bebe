<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrizeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'initial_value' => ['required', 'numeric', 'min:0'],
            'photo_path' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'display_order' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'string', 'in:pending,active,finished'],
            'winner_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do prêmio é obrigatório.',
            'name.string' => 'O nome do prêmio deve ser um texto válido.',
            'name.min' => 'O nome do prêmio deve ter pelo menos 3 caracteres.',
            'name.max' => 'O nome do prêmio não pode ter mais de 255 caracteres.',
            'initial_value.required' => 'O valor inicial do lance é obrigatório.',
            'initial_value.numeric' => 'O valor inicial deve ser um número válido.',
            'initial_value.min' => 'O valor inicial não pode ser negativo.',
            'photo_path.image' => 'O arquivo enviado deve ser uma imagem.',
            'photo_path.mimes' => 'A foto deve estar no formato: JPG, JPEG, PNG ou WEBP.',
            'photo_path.max' => 'A foto não pode ultrapassar 2MB.',
            'display_order.required' => 'A ordem de exibição é obrigatória.',
            'display_order.integer' => 'A ordem de exibição deve ser um número inteiro.',
            'display_order.min' => 'A ordem de exibição deve ser no mínimo 1.',
            'status.in' => 'O status informado é inválido.',
            'winner_id.exists' => 'O usuário vencedor selecionado não existe.',
        ];
    }
}