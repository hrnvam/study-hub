<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewLikeNotification extends Notification
{
    use Queueable;

    public function __construct(private User $liker, private Post|Comment $likeable)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        if ($this->likeable instanceof Post) {
            return [
                'actor' => $this->liker->name,
                'message' => $this->liker->name.' liked your lesson "'.$this->likeable->title.'"',
                'url' => route('posts.show', $this->likeable),
            ];
        }

        return [
            'actor' => $this->liker->name,
            'message' => $this->liker->name.' liked your comment on "'.$this->likeable->post->title.'"',
            'url' => route('posts.show', $this->likeable->post_id).'#comment-'.$this->likeable->id,
        ];
    }
}
