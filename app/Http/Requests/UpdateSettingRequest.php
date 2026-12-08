<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'timer_seconds' => ['required_without:settings', 'nullable', 'integer', 'min:10', 'max:3600'],
            'settings' => ['nullable', 'array'],
            'settings.*.key' => ['required_with:settings', 'string', 'max:100'],
            'settings.*.value' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'timer_seconds.required_without' => 'Informe a duração padrão da rodada em segundos.',
            'timer_seconds.integer' => 'O tempo deve ser um número inteiro em segundos.',
            'timer_seconds.min' => 'O tempo mínimo da rodada é de 10 segundos.',
            'timer_seconds.max' => 'O tempo máximo da rodada é de 3600 segundos.',
            'settings.array' => 'Formato inválido para as configurações.',
            'settings.*.key.required_with' => 'A chave da configuração é obrigatória.',
            'settings.*.key.max' => 'A chave deve ter no máximo 100 caracteres.',
            'settings.*.value.max' => 'O valor deve ter no máximo 200 caracteres.',
        ];
    }
}