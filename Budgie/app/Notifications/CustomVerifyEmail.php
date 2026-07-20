<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;

class CustomVerifyEmail extends Notification
{
    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject(Lang::get('Confirmez votre adresse e-mail'))
            ->greeting('Bonjour ' . ($notifiable->first_name ?? ''))
            ->line("Merci d'avoir créé un compte sur Budgie. Cliquez sur le bouton ci-dessous pour vérifier votre adresse e-mail et activer votre compte.")
            ->action(Lang::get('Vérifier mon e-mail'), $verificationUrl)
            ->line(Lang::get("Si vous n'avez pas créé de compte, aucune action n'est requise."));
    }

    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
