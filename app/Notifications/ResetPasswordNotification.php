<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public $token; // 👈 declarar la propiedad

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Restablece tu contraseña - ' . config('app.name'))
            ->greeting('Hola ' . $notifiable->nombre . ' ' . $notifiable->ap_paterno)
            ->line('Recibimos una solicitud para restablecer la contraseña de tu cuenta en ' . config('app.name') . '.')
            ->action('Restablecer contraseña', $url)
            ->line('Este enlace expirará en ' . config('auth.passwords.users.expire') . ' minutos.')
            ->line('Si no solicitaste este cambio, puedes ignorar este correo y tu contraseña seguirá siendo la misma.')
            ->salutation('Saludos, el equipo de ' . config('app.name'));
    }
}