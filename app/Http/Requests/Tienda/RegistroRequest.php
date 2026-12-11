<?php

namespace App\Http\Requests\Tienda;

use App\Rules\ContrasenaSegura;
use Illuminate\Foundation\Http\FormRequest;

/** Registro de un cliente: el correo es su nombre de usuario. */
class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'max:72', ContrasenaSegura::regla()],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nombre completo', 'email' => 'correo electrónico', 'password' => 'contraseña', 'foto' => 'imagen'];
    }

    public function messages(): array
    {
        return ['email.unique' => 'Ya existe una cuenta con ese correo.'];
    }
}
