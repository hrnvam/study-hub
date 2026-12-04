<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use App\Notifications\NewLikeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_author_is_notified_about_a_new_comment(): void
    {
        Notification::fake();
        $post = Post::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('comments.store', $post), ['content' => 'Nice lesson!']);

        Notification::assertSentTo($post->user, NewCommentNotification::class);
    }

    public function test_no_notification_when_commenting_on_own_post(): void
    {
        Notification::fake();
        $post = Post::factory()->create();

        $this->actingAs($post->user)->post(route('comments.store', $post), ['content' => 'Small update']);

        Notification::assertNothingSent();
    }

    public function test_owner_is_notified_when_post_or_comment_is_liked_but_not_when_unliked(): void
    {
        Notification::fake();
        $liker = User::factory()->create();
        $post = Post::factory()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($liker)->post(route('posts.like', $post));
        $this->actingAs($liker)->post(route('comments.like', $comment));
        $this->actingAs($liker)->post(route('posts.like', $post));

        Notification::assertSentToTimes($post->user, NewLikeNotification::class, 1);
        Notification::assertSentTo($comment->user, NewLikeNotification::class);
    }

    public function test_notifications_page_shows_unread_count_and_marks_as_read(): void
    {
        $post = Post::factory()->create();
        $author = $post->user;
        $commenter = User::factory()->create(['name' => 'Olena Student']);

        $this->actingAs($commenter)->post(route('comments.store', $post), ['content' => 'Thank you!']);

        $this->actingAs($author)->get(route('posts.index'))->assertSee('1<span class="sr-only"> unread</span>', false);
        $this->actingAs($author)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Olena Student commented on your lesson');

        $this->actingAs($author)->post(route('notifications.read'))->assertRedirect(route('notifications.index'));
        $this->assertSame(0, $author->fresh()->unreadNotifications()->count());
    }

    public function test_guest_cannot_see_notifications(): void
    {
        $this->get(route('notifications.index'))->assertRedirect('/login');
    }
}
