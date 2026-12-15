<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Correo de "recuperar contraseña" en castellano.
        // Laravel lo envía solo desde Password::sendResetLink(); aquí cambiamos el texto.
        ResetPassword::toMailUsing(function ($user, string $token) {
            $url = route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ]);

            return (new MailMessage)
                ->subject('LAL-D · Cambiar la contraseña')
                ->greeting('Hola, ' . $user->name)
                ->line('Hemos recibido una petición para cambiar la contraseña de tu cuenta de la intranet de LAL-D.')
                ->action('Cambiar la contraseña', $url)
                ->line('El enlace caduca en 60 minutos.')
                ->line('Si no lo has pedido tú, ignora este correo: tu contraseña no cambiará.')
                ->salutation('Asociación LAL-D');
        });
    }
}
