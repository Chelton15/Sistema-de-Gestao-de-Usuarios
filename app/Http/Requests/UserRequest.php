<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   // app/Http/Requests/UserRequest.php

public function rules(): array
{
    $user = $this->route('user'); // User ou null

    return [
        'name' => ['required'],
        'email' => [
            'required',
            'email',
            Rule::unique('users', 'email')->ignore($user),
        ],
        'password' => $this->isMethod('post')
            ? ['required', 'min:6']
            : ['nullable', 'min:6'],
        
        'contato' => ['nullable', 'string', 'max:12'],
        'endereco' => ['nullable', 'string', 'max:255'],
    ];
}


    public function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório.',

            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',

            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter no mínimo 6 caracteres.',

            'telefone.string' => 'O telefone deve ser um texto válido.',
            'telefone.max' => 'O telefone deve ter no máximo 17 caracteres.',

            'endereco.string' => 'O endereço deve ser um texto válido.',
            'endereco.max' => 'O endereço deve ter no máximo 255 caracteres.',

            
        ];
    }
}
