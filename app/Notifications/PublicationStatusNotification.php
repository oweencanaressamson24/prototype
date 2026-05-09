<?php

namespace App\Notifications;

use App\Models\Publication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PublicationStatusNotification extends Notification
{
    use Queueable;

    protected $publication;
    protected $message;

    public function __construct(Publication $publication, string $message)
    {
        $this->publication = $publication;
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
            'publication_id' => $this->publication->id,
            'article_title' => $this->publication->article_title,
            'journal_name' => $this->publication->journal_name,
            'message' => $this->message,
        ];
    }
}
