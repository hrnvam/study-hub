<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_like(): void
    {
        $post = Post::factory()->create();

        $this->post(route('posts.like', $post))->assertRedirect('/login');
        $this->assertDatabaseCount('likes', 0);
    }

    public function test_user_likes_and_unlikes_a_lesson(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($user)->post(route('posts.like', $post))
            ->assertRedirect(route('posts.show', $post).'#lesson');

        $this->assertDatabaseHas('likes', [
            'user_id' => $user->id,
            'likeable_id' => $post->id,
            'likeable_type' => Post::class,
        ]);
        $this->actingAs($user)->get(route('posts.show', $post))->assertSee('aria-pressed="true"', false);

        $this->actingAs($user)->post(route('posts.like', $post));
        $this->assertDatabaseCount('likes', 0);
    }

    public function test_user_likes_a_comment_through_the_same_likes_table(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($user)->post(route('comments.like', $comment))
            ->assertRedirect(route('posts.show', $comment->post_id).'#comment-'.$comment->id);

        $like = Like::firstOrFail();
        $this->assertTrue($like->likeable->is($comment));
        $this->assertSame(1, $comment->likes()->count());
    }

    public function test_like_counts_are_shown(): void
    {
        $post = Post::factory()->create();
        User::factory()->count(3)->create()->each(fn (User $user) => $post->likes()->create(['user_id' => $user->id]));

        $this->get(route('posts.show', $post))->assertSee('3 likes');
    }
}
