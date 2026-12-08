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
            'timer_seconds' => ['required', 'integer', 'min:10', 'max:3600'],
        ];
    }

    public function messages(): array
    {
        return [
            'timer_seconds.required' => 'Informe a duração padrão da rodada em segundos.',
            'timer_seconds.integer' => 'O tempo deve ser um número inteiro em segundos.',
            'timer_seconds.min' => 'O tempo mínimo da rodada é de 10 segundos.',
            'timer_seconds.max' => 'O tempo máximo da rodada é de 3600 segundos.',
        ];
    }
}