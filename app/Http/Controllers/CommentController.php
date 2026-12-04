<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): JsonResponse|RedirectResponse
    {
        Gate::authorize('create', Comment::class);

        $comment = $post->comments()->create([
            'content' => $request->validated('content'),
            'user_id' => $request->user()->id,
        ]);

        if ($post->user_id !== $request->user()->id) {
            $post->user->notify(new NewCommentNotification($comment));
        }

        if ($request->expectsJson()) {
            $comment->setRelation('post', $post)->load('user');

            return response()->json([
                'html' => view('comments._comment', compact('comment'))->render(),
                'count' => $post->comments()->count(),
            ], 201);
        }

        return redirect()->to(route('posts.show', $post).'#comment-'.$comment->id)
            ->with('status', 'Comment posted.');
    }

    public function edit(Comment $comment): View
    {
        Gate::authorize('update', $comment);

        return view('comments.edit', ['comment' => $comment->load('post')]);
    }

    public function update(StoreCommentRequest $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('update', $comment);

        $comment->update(['content' => $request->validated('content')]);

        return redirect()->to(route('posts.show', $comment->post).'#comment-'.$comment->id)
            ->with('status', 'Comment updated.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);

        $post = $comment->post;
        $comment->delete();

        return redirect()->route('posts.show', $post)->with('status', 'Comment deleted.');
    }
}
