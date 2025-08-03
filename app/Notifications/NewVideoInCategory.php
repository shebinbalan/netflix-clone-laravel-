<?php

namespace App\Notifications;

use App\Models\Video;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue; 

class NewVideoInCategory extends Notification implements ShouldQueue
{
    use Queueable;

    protected $video;

    /**
     * Create a new notification instance.
     */
    public function __construct(Video $video)
    {
        $this->video = $video;
    }

    /**
     * Delivery channels: database + mail
     */
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Store notification in database
     */
    public function toDatabase($notifiable): array
    {
        return [
            'message' => '🎬 New video in a category you like: ' . $this->video->title,
            'video_id' => $this->video->id,
        ];
    }

    /**
     * Send notification via email
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Video Recommendation 🎥')
            ->line('A new video has been added in a category you like!')
            ->line('👉 ' . $this->video->title)
            ->action('Watch Now', route('videos.show', $this->video->id))
            ->line('Enjoy your content!');
    }

    /**
     * Optional: array format
     */
    public function toArray($notifiable): array
    {
        return [
            'video_id' => $this->video->id,
            'title' => $this->video->title,
        ];
    }
}
