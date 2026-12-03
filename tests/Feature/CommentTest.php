<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    private Post $post;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->post = Post::factory()->create();
    }

    private function student(): User
    {
        return User::factory()->create(['role_id' => Role::where('name', 'student')->value('id')]);
    }

    public function test_guest_sees_login_prompt_and_cannot_comment(): void
    {
        $this->get(route('posts.show', $this->post))->assertSee('to join the discussion');
        $this->post(route('comments.store', $this->post), ['content' => 'Hello'])->assertRedirect('/login');
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_user_posts_comment_with_normal_form(): void
    {
        $student = $this->student();

        $response = $this->actingAs($student)
            ->post(route('comments.store', $this->post), ['content' => 'Very clear explanation, thanks!']);

        $comment = Comment::firstOrFail();
        $response->assertRedirect(route('posts.show', $this->post).'#comment-'.$comment->id);
        $this->assertSame($student->id, $comment->user_id);

        $this->get(route('posts.show', $this->post))
            ->assertSee('Very clear explanation, thanks!')
            ->assertSee($student->name);
    }

    public function test_user_posts_comment_with_ajax(): void
    {
        $student = $this->student();

        $this->actingAs($student)
            ->postJson(route('comments.store', $this->post), ['content' => 'Posted without reload'])
            ->assertCreated()
            ->assertJson(['count' => 1])
            ->assertJsonPath('html', fn (string $html) => str_contains($html, 'Posted without reload')
                && str_contains($html, e($student->name)));
    }

    public function test_comment_is_validated_for_ajax_and_normal_form(): void
    {
        $student = $this->student();

        $this->actingAs($student)
            ->postJson(route('comments.store', $this->post), ['content' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');

        $this->actingAs($student)
            ->post(route('comments.store', $this->post), ['content' => str_repeat('a', 1001)])
            ->assertSessionHasErrors('content');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_author_can_edit_own_comment(): void
    {
        $student = $this->student();
        $comment = Comment::factory()->for($this->post)->for($student)->create();

        $this->actingAs($student)->get(route('comments.edit', $comment))->assertOk()->assertSee($comment->content);

        $this->actingAs($student)
            ->put(route('comments.update', $comment), ['content' => 'Corrected comment'])
            ->assertRedirect(route('posts.show', $this->post).'#comment-'.$comment->id);

        $this->assertSame('Corrected comment', $comment->fresh()->content);
    }

    public function test_user_cannot_edit_someone_elses_comment(): void
    {
        $comment = Comment::factory()->for($this->post)->for($this->student())->create();
        $other = $this->student();

        $this->actingAs($other)->get(route('comments.edit', $comment))->assertForbidden();
        $this->actingAs($other)->put(route('comments.update', $comment), ['content' => 'Hacked'])->assertForbidden();
        $this->assertNotSame('Hacked', $comment->fresh()->content);
    }
}
