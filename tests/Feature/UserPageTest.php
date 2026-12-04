<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_page_lists_profile_posts_and_comments(): void
    {
        $user = User::factory()->has(Profile::factory(), 'profile')->create();
        $post = Post::factory()->for($user)->create();
        $otherPost = Post::factory()->create();
        $comment = Comment::factory()->for($user)->for($otherPost)->create();

        $this->get(route('users.show', $user))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->profile->bio)
            ->assertSee($post->title)
            ->assertSee($otherPost->title)
            ->assertSee(route('posts.show', $otherPost).'#comment-'.$comment->id);
    }

    public function test_author_names_link_to_user_page(): void
    {
        $post = Post::factory()->create();
        $comment = Comment::factory()->for($post)->create();

        $this->get(route('posts.index'))->assertSee(route('users.show', $post->user));
        $this->get(route('posts.show', $post))
            ->assertSee(route('users.show', $post->user))
            ->assertSee(route('users.show', $comment->user));
    }
}
