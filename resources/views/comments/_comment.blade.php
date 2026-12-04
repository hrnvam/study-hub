<article id="comment-{{ $comment->id }}" class="mb-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
    <p class="text-sm text-slate-600">
        <a href="{{ route('users.show', $comment->user) }}" class="font-medium text-indigo-700 underline">{{ $comment->user->name }}</a>
        · <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
        @if ($comment->updated_at->gt($comment->created_at))
            · <span>edited</span>
        @endif
    </p>
    <p class="mt-1 whitespace-pre-line text-slate-800">{{ $comment->content }}</p>

    <div class="mt-2">
        @include('likes._button', [
            'action' => route('comments.like', $comment),
            'liked' => (bool) $comment->liked_by_me,
            'count' => $comment->likes_count,
            'label' => 'comment by '.$comment->user->name,
        ])
    </div>

    @canany(['update', 'delete'], $comment)
        <div class="mt-2 flex gap-4 text-sm">
            @can('update', $comment)
                <a href="{{ route('comments.edit', $comment) }}" class="text-indigo-700 underline hover:text-indigo-900">
                    Edit<span class="sr-only"> comment by {{ $comment->user->name }}</span>
                </a>
            @endcan
            @can('delete', $comment)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                      onsubmit="return confirm('Delete this comment?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-700 underline hover:text-red-900">
                        Delete<span class="sr-only"> comment by {{ $comment->user->name }}</span>
                    </button>
                </form>
            @endcan
        </div>
    @endcanany
</article>
