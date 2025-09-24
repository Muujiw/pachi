<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewUser extends Notification
{
    use Queueable;
    public $password;

    /**
     * Create a new notification instance.
     */
    public function __construct($randompassword)
    {
        $this->password = $randompassword;
    }
    

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('Tu as récemment commandé un produit sur notre site. Nous t\'en remercions ! Voici le mot de passe de ton compte, nous te conseillons de le changer dès ta première connexion : '. $this->password.'')
                    ->action('Clique ici pour te connecter', url('/login'))
                    ->line('Merci de ta confiance !')
                    ->subject('Ton compte Pachi Pachi !');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
