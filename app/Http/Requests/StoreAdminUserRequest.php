<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAdminUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique'],
            'password'    => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'avatar_seed' => ['nullable', 'string'],
            'balance'     => ['required', 'decimal:2'],
            'is_admin'    => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
          'name.required'      => 'O campo nome é obigatório.',
          'email.required'     => 'O campo e-mail é obrigatório.',
          'email.unique'       => 'Este e-mail já está cadastrado.',
          'password.required'  => 'A senha é obrigatória.',
          'password.min'       => 'A senha deve ter pelo menos 8 caracteres.',
          'password.confirmed' => 'A confirmação de senha não confere.',
          'is_admin.required'  => 'Selecione o perfil de acesso.',
        ];
    }
}
