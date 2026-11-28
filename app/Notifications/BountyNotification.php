<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BountyNotification extends Notification
{
    use Queueable;

    public function __construct(public string $pesan, public ?string $tautan = null) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['pesan' => $this->pesan, 'tautan' => $this->tautan];
    }
}