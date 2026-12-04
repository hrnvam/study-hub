<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Notifications\NewLikeNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function togglePost(Request $request, Post $post): RedirectResponse
    {
        $this->toggle($request, $post);

        return redirect()->to(route('posts.show', $post).'#lesson');
    }

    public function toggleComment(Request $request, Comment $comment): RedirectResponse
    {
        $this->toggle($request, $comment);

        return redirect()->to(route('posts.show', $comment->post_id).'#comment-'.$comment->id);
    }

    private function toggle(Request $request, Post|Comment $likeable): void
    {
        $existing = $likeable->likes()->where('user_id', $request->user()->id)->first();

        if ($existing) {
            $existing->delete();
        } else {
            $likeable->likes()->create(['user_id' => $request->user()->id]);

            if ($likeable->user_id !== $request->user()->id) {
                $likeable->user->notify(new NewLikeNotification($request->user(), $likeable));
            }
        }
    }
}
