<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Cotizacion;

class User extends Authenticatable implements MustVerifyEmail
{
    /*
    |--------------------------------------------------------------------------
    | Roles de trabajadores
    |--------------------------------------------------------------------------
    | Se guardan en la columna `rol`. NULL = usuario externo (cliente), que usa
    | su propio panel (/dashboard). Los trabajadores entran al panel /admin y
    | solo ven las secciones de su rol. Para dar o quitar una sección a un rol,
    | edita PERMISOS.
    */
    public const ROL_ADMIN  = 'admin';
    public const ROL_VENTAS = 'ventas';
    public const ROL_RRHH   = 'rrhh';

    /** Nombre visible de cada rol (null = usuario externo). */
    public const ROLES = [
        self::ROL_ADMIN  => 'Administrador',
        self::ROL_VENTAS => 'Ventas',
        self::ROL_RRHH   => 'Recursos Humanos',
    ];

    /** Secciones del panel /admin a las que entra cada rol. El admin entra a todo. */
    public const PERMISOS = [
        self::ROL_VENTAS => ['productos', 'cotizaciones'],
        self::ROL_RRHH   => ['usuarios', 'postulaciones'],
    ];

    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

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
    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function esAdmin(): bool
    {
        return $this->rol === self::ROL_ADMIN;
    }

    /** Trabajador de SMTEK (admin, ventas o RRHH): entra al panel /admin. */
    public function esTrabajador(): bool
    {
        return array_key_exists((string) $this->rol, self::ROLES);
    }

    /** ¿Puede entrar a esta sección del panel? (productos, cotizaciones, usuarios, postulaciones, roles) */
    public function puedeAcceder(string $seccion): bool
    {
        if ($this->esAdmin()) {
            return true;
        }

        return in_array($seccion, self::PERMISOS[$this->rol] ?? [], true);
    }

    public function nombreRol(): string
    {
        return self::ROLES[$this->rol] ?? 'Usuario';
    }

    /**
     * TEMPORAL: los trabajadores no necesitan verificar su correo mientras se
     * revisan cambios sin SMTP en producción. Quitar este método para volver a exigirlo.
     */
    public function hasVerifiedEmail(): bool
    {
        return $this->esTrabajador() || parent::hasVerifiedEmail();
    }
}
