<?php

namespace App\Http\Requests\Tienda;

use App\Models\Catalogos\MetodoPago;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

/** Validación de formato de la tarjeta de prueba. Nada de esto se guarda salvo los últimos 4 dígitos. */
class PagoTarjetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['numero' => preg_replace('/\D/', '', (string) $this->input('numero'))]);
    }

    public function rules(): array
    {
        // Sin «metodo» se asume tarjeta (el formulario anterior y las pruebas existentes siguen igual).
        if ($this->input('metodo') === MetodoPago::EFECTIVO) {
            return ['metodo' => ['required', 'in:'.MetodoPago::EFECTIVO]];
        }

        return [
            'metodo' => ['nullable', 'in:'.MetodoPago::TARJETA.','.MetodoPago::EFECTIVO],
            'numero' => ['required', 'digits_between:13,19', function (string $atributo, mixed $valor, Closure $falla) {
                if (! self::luhn((string) $valor)) {
                    $falla('El número de tarjeta no es válido.');
                }
            }],
            'nombre' => ['required', 'string', 'min:3', 'max:60'],
            'vence' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/', function (string $atributo, mixed $valor, Closure $falla) {
                if (preg_match('/^(\d{2})\/(\d{2})$/', (string) $valor, $m) && now()->startOfMonth()->gt(now()->setDate(2000 + (int) $m[2], (int) $m[1], 1)->startOfMonth())) {
                    $falla('La tarjeta está vencida.');
                }
            }],
            'cvv' => ['required', 'digits_between:3,4'],
        ];
    }

    public function messages(): array
    {
        return ['vence.regex' => 'Use el formato MM/AA, por ejemplo 08/29.', 'metodo.in' => 'Elija Tarjeta o Efectivo.'];
    }

    public function attributes(): array
    {
        return ['numero' => 'número de tarjeta', 'nombre' => 'nombre en la tarjeta', 'vence' => 'vencimiento', 'cvv' => 'código de seguridad'];
    }

    /** Algoritmo de Luhn: detecta errores de digitación en el número. */
    public static function luhn(string $numero): bool
    {
        $suma = 0;
        foreach (array_reverse(str_split($numero)) as $i => $digito) {
            $d = (int) $digito;
            if ($i % 2 === 1 && ($d *= 2) > 9) {
                $d -= 9;
            }
            $suma += $d;
        }

        return $suma % 10 === 0;
    }
}
