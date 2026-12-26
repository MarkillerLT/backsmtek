<?php

namespace App\Providers;

use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use App\Models\User;
use App\Models\Cotizacion;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // `php artisan serve` (development) drops container env vars that are not
        // whitelisted; TRUSTED_PROXIES comes from docker-compose.yml.
        ServeCommand::$passthroughVariables[] = 'TRUSTED_PROXIES';
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Permisos del panel por rol: @can('acceder', 'productos') en vistas,
        // ->middleware('seccion:productos') en rutas. Ver User::PERMISOS.
        Gate::define('acceder', fn (User $user, string $seccion) => $user->puedeAcceder($seccion));

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verifica tu correo electrónico')
                ->greeting('¡Hola!')
                ->line('Gracias por registrarte. Haz clic en el botón para confirmar tu correo electrónico.')
                ->action('Verificar correo', $url)
                ->line('El enlace caduca en '.config('auth.verification.expire', 60).' minutos.')
                ->line('Si no creaste una cuenta, puedes ignorar este mensaje.')
                ->salutation('Saludos, '.config('app.name'));
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Restablece tu contraseña')
                ->greeting('¡Hola!')
                ->line('Recibimos una solicitud para restablecer la contraseña de tu cuenta.')
                ->action('Restablecer contraseña', $url)
                ->line('El enlace caduca en '.config('auth.passwords.'.config('auth.defaults.passwords').'.expire').' minutos.')
                ->line('Si no solicitaste este cambio, no tienes que hacer nada.')
                ->salutation('Saludos, '.config('app.name'));
        });

        View::composer('components.admin.*', function ($view) {

        $view->with(
            'cotizacionesPendientes',
            Cotizacion::where('estado', 'pendiente')->count()
        );

        });
    }
}
