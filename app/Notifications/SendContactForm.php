<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendContactForm extends Notification
{
    use Queueable;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nova kontakt poruka sa sajta')
            ->greeting('Pozdrav!')
            ->line('Stigla je nova poruka sa kontakt forme.')
            ->line('Ime: ' . $this->data['name'])
            ->line('Email: ' . $this->data['email'])
            ->line('Poruka: ' . $this->data['message'])
            ->salutation('Fudbalski kamp Nemanja Vidić');
    }
}
