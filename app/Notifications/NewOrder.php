<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrder extends Notification
{
    use Queueable;
    public $order;

    public $user;

    public $plushies;

    public $prices;

    public $quantities;

    public $address;

    public $user_id;

    /**
     * Create a new notification instance.
     */
    public function __construct($order)
    {
        $this->order = $order;
        $this->user = $order->user->name;

        $this->plushies = explode(',', $order->plushie);
        $this->prices = explode(',', $order->prices);
        $this->quantities = explode(',', $order->quantities);
        $this->address = json_decode($order->address, true);
        $this->user_id = $order->user_id;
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
                    ->line('Nouvelle commande de ' . $this->user . 'user id: ' . $this->user_id)
                    ->line('Adresse: ' . $this->address['line1'] . ', ' . $this->address['city'] . ', ' . $this->address['postal_code'] . ', ' . $this->address['country'])
                    ->line('Total: ' . $this->order->total / 100 . '€')
                    ->action('Voir', url('/admin/orders'))
                    ->line('Thank you for using our application!')
                    ->subject('Nouvelle commande de ' . $this->user);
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
