<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailBase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;

class VerifyEmailFrench extends VerifyEmailBase
{
    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject(Lang::get('Confirmer votre adresse e-mail'))
            ->greeting(Lang::get('Bonjour :name !', ['name' => $notifiable->first_name]))
            ->line(Lang::get('Veuillez cliquer sur le bouton ci-dessous pour confirmer votre adresse e-mail.'))
            ->action(Lang::get('Confirmer mon adresse e-mail'), $verificationUrl)
            ->line(Lang::get('Si vous n’avez pas créé de compte, aucune action supplémentaire n’est requise.'))
            ->salutation(Lang::get('Cordialement,'));
    }
}
