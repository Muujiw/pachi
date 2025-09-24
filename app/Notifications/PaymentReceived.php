<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class PaymentReceived extends Notification
{
    use Queueable;

    public $amount;
    public $user;
    public $plushie;
    public $invoiceUrl;
    public $orderid;
    public $object;


    
    public function __construct($session, $invoiceUrl, $order_id)
    {
        


        $this->amount = $session->amount_total / 100;
        $this->object = $session->object;
        if ($this->object === 'checkout.session') {
            
        $this->user = $session->customer_details->name;
        $this->plushie = $session->metadata->name;
        }
        $this->invoiceUrl = $invoiceUrl;
        $this->orderid = $order_id;
        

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
        $invoiceUrl = URL::to($this->invoiceUrl);
        if ($this->object ==='checkout.session') {
        return (new MailMessage)
                    ->line('Merci pour ta commande #'. $this->orderid .' ! Nous t\'avertirons lorsque ta commande sera expédiée. En attendant, tu peux télécharger ta facture en cliquant sur le bouton ci-dessous.')
                    ->action('Ta facture', url($invoiceUrl))
                    ->line('Merci de ta confiance !')
                    ->subject('Ta commande ! #'. $this->orderid);
    } else {
        return (new MailMessage)
                    ->line('Merci pour ta commande #'. $this->orderid .' ! Nous t\'avertirons lorsque ta commande sera expédiée.')
                    ->action('Voir ta commande', url($invoiceUrl))
                    ->line('Merci de ta confiance !')
                    ->subject('Ton reçu ! #'. $this->orderid);
    }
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
