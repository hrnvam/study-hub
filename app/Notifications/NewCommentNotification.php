<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewCommentNotification extends Notification
{
    use Queueable;

    public function __construct(private Comment $comment)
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
        return [
            'actor' => $this->comment->user->name,
            'message' => $this->comment->user->name.' commented on your lesson "'.$this->comment->post->title.'": '
                .Str::limit($this->comment->content, 80),
            'url' => route('posts.show', $this->comment->post_id).'#comment-'.$this->comment->id,
        ];
    }
}
