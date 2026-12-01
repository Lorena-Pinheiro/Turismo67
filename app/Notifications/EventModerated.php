<?php

namespace App\Notifications;

use App\Models\TourismEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EventModerated extends Notification
{
    use Queueable;

    public function __construct(private TourismEvent $event) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toDatabase(object $notifiable): array
    {
        return [
            'event_id' => $this->event->id,
            'event_name' => $this->event->name,
            'status' => $this->event->status,
            'rejection_reason' => $this->event->rejection_reason,
            'message' => $this->event->status === 'approved'
                ? 'Seu evento foi aprovado e publicado.'
                : 'Seu evento foi reprovado. Revise as informações solicitadas.',
        ];
    }
}
