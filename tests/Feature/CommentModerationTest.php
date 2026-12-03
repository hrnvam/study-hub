<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    private Post $post;

    private User $tutor;

    private Comment $comment;

    private User $commenter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->tutor = $this->userWithRole('tutor');
        $this->post = Post::factory()->for($this->tutor)->create();
        $this->commenter = $this->userWithRole('student');
        $this->comment = Comment::factory()->for($this->post)->for($this->commenter)->create();
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role_id' => Role::where('name', $role)->value('id')]);
    }

    private function deleteAs(User $user)
    {
        return $this->actingAs($user)->delete(route('comments.destroy', $this->comment));
    }

    public function test_guest_cannot_delete_comment(): void
    {
        $this->delete(route('comments.destroy', $this->comment))->assertRedirect('/login');
        $this->assertModelExists($this->comment);
    }

    public function test_author_can_delete_own_comment(): void
    {
        $this->deleteAs($this->commenter)->assertRedirect(route('posts.show', $this->post));
        $this->assertModelMissing($this->comment);
    }

    public function test_other_student_cannot_delete_comment(): void
    {
        $other = $this->userWithRole('student');

        $this->actingAs($other)->get(route('posts.show', $this->post))->assertDontSee('Delete');
        $this->deleteAs($other)->assertForbidden();
        $this->assertModelExists($this->comment);
    }

    public function test_tutor_moderates_comments_on_own_lesson(): void
    {
        $this->deleteAs($this->tutor)->assertRedirect(route('posts.show', $this->post));
        $this->assertModelMissing($this->comment);
    }

    public function test_tutor_cannot_moderate_another_tutors_lesson(): void
    {
        $this->deleteAs($this->userWithRole('tutor'))->assertForbidden();
        $this->assertModelExists($this->comment);
    }

    public function test_admin_can_delete_any_comment(): void
    {
        $this->deleteAs($this->userWithRole('admin'))->assertRedirect(route('posts.show', $this->post));
        $this->assertModelMissing($this->comment);
    }
}
