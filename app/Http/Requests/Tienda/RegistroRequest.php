<?php

namespace App\Http\Requests\Tienda;

use App\Rules\ContrasenaSegura;
use App\Support\Busqueda;
use Illuminate\Foundation\Http\FormRequest;

/** Registro de un cliente: el correo es su nombre de usuario. */
class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** El nombre sin espacios de más y el correo en minúsculas: así «Ana@X.com» y «ana@x.com» son la misma cuenta. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => Busqueda::normalizar($this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'telefono' => Busqueda::normalizar($this->input('telefono')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+()\s-]{8,20}$/'],
            'password' => ['required', 'confirmed', 'max:72', ContrasenaSegura::regla()],
            'password_confirmation' => ['required'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100,max_width=8000,max_height=8000'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nombre completo', 'email' => 'correo electrónico', 'telefono' => 'teléfono', 'password' => 'contraseña', 'foto' => 'imagen'];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Escriba su nombre completo.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'email.required' => 'Escriba su correo electrónico.',
            'email.email' => 'Escriba un correo válido, por ejemplo nombre@correo.com.',
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'telefono.regex' => 'Escriba un teléfono válido: solo números, espacios, + - ( ), de 8 a 20 caracteres.',
            'password.required' => 'Escriba una contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password_confirmation.required' => 'Repita la contraseña.',
            'foto.required' => 'Suba una imagen de perfil.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'La imagen debe ser JPG, PNG o WebP.',
            'foto.max' => 'La imagen no puede superar los 2 MB.',
            'foto.uploaded' => 'No se pudo subir la imagen (máximo 2 MB). Elíjala de nuevo.',
            'foto.dimensions' => 'La imagen debe medir al menos 100 × 100 píxeles.',
        ];
    }
}
