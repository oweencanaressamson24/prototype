<?php

namespace App\Notifications;

use App\Models\Presentation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PresentationStatusNotification extends Notification
{
    use Queueable;

    protected $presentation;
    protected $message;

    public function __construct(Presentation $presentation, string $message)
    {
        $this->presentation = $presentation;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        // Using 'database' to store notifications in the database.
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'presentation_id' => $this->presentation->id,
            'paper_title' => $this->presentation->paper_title,
            'event_name' => $this->presentation->event_name,
            'message' => $this->message,
        ];
    }
}
