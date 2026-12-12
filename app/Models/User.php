<?php

namespace App\Models;

use App\Mail\ConfirmarCuentaMail;
use App\Mail\RestablecerContrasenaMail;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Laravel\Sanctum\HasApiTokens;

/** «rol» y «clienteId» no son asignables en masa: nunca vienen de un formulario. */
#[Fillable(['name', 'email', 'telefono', 'password', 'foto'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    public const ADMIN = 'ADMIN';

    public const CLIENTE = 'CLIENTE';

    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function esAdmin(): bool
    {
        return $this->rol === self::ADMIN;
    }

    /** Ficha de cliente (se crea al confirmar el correo). */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'clienteId', 'clienteId');
    }

    public function sendPasswordResetNotification($token): void
    {
        $enlace = route('password.reset', ['token' => $token, 'email' => $this->email]);

        Mail::to($this->email)->send(new RestablecerContrasenaMail($this, $enlace));
    }

    /** Correo de confirmación con enlace firmado de 60 minutos. */
    public function sendEmailVerificationNotification(): void
    {
        $enlace = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $this->getKey(),
            'hash' => sha1($this->getEmailForVerification()),
        ]);

        Mail::to($this->email)->send(new ConfirmarCuentaMail($this, $enlace));
    }
}
