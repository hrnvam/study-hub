<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Storage::fake('public');
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role_id' => Role::where('name', $role)->value('id')]);
    }

    private function validData(array $overrides = []): array
    {
        return [
            'title' => 'Phrasal verbs with "take"',
            'content' => 'Take off, take up, take over: meanings and examples.',
            'category_id' => Category::factory()->create()->id,
            'tags' => Tag::factory()->count(2)->create()->pluck('id')->all(),
            ...$overrides,
        ];
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/posts/create')->assertRedirect('/login');
        $this->post('/posts', $this->validData())->assertRedirect('/login');
    }

    public function test_tutor_creates_lesson_with_tags_and_image(): void
    {
        $tutor = $this->userWithRole('tutor');
        $data = $this->validData(['image' => UploadedFile::fake()->image('board.jpg', 800, 600)]);

        $this->actingAs($tutor)->get('/posts/create')->assertOk();
        $response = $this->actingAs($tutor)->post('/posts', $data);

        $post = Post::firstOrFail();
        $response->assertRedirect(route('posts.show', $post));
        $this->assertSame($tutor->id, $post->user_id);
        $this->assertEqualsCanonicalizing($data['tags'], $post->tags->pluck('id')->all());
        Storage::disk('public')->assertExists($post->image_path);

        $this->get(route('posts.show', $post))->assertSee(Storage::url($post->image_path));
    }

    public function test_lesson_input_is_validated(): void
    {
        $tutor = $this->userWithRole('tutor');

        $this->actingAs($tutor)->post('/posts', [
            'title' => '',
            'content' => 'short',
            'category_id' => 999,
            'tags' => [999],
            'image' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['title', 'content', 'category_id', 'tags.0', 'image']);

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_author_can_edit_and_replace_image(): void
    {
        $tutor = $this->userWithRole('tutor');
        $oldImage = UploadedFile::fake()->image('old.png')->store('posts', 'public');
        $post = Post::factory()->for($tutor)->create(['image_path' => $oldImage]);

        $this->actingAs($tutor)->get(route('posts.edit', $post))->assertOk()->assertSee($post->title);

        $this->actingAs($tutor)->put(route('posts.update', $post), $this->validData([
            'title' => 'Updated title',
            'image' => UploadedFile::fake()->image('new.png'),
        ]))->assertRedirect(route('posts.show', $post));

        $post->refresh();
        $this->assertSame('Updated title', $post->title);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($post->image_path);
    }

    public function test_other_user_cannot_edit_or_delete(): void
    {
        $post = Post::factory()->for($this->userWithRole('tutor'))->create();
        $otherUser = $this->userWithRole('tutor'); // інший tutor, не автор

        $this->actingAs($otherUser)->get(route('posts.edit', $post))->assertForbidden();
        $this->actingAs($otherUser)->put(route('posts.update', $post), $this->validData())->assertForbidden();
        $this->actingAs($otherUser)->delete(route('posts.destroy', $post))->assertForbidden();
        $this->assertModelExists($post);
    }

    public function test_author_can_delete_lesson_and_its_image(): void
    {
        $tutor = $this->userWithRole('tutor');
        $image = UploadedFile::fake()->image('x.png')->store('posts', 'public');
        $post = Post::factory()->for($tutor)->create(['image_path' => $image]);

        $this->actingAs($tutor)->get(route('posts.show', $post))->assertSee('Edit')->assertSee('Delete');
        $this->actingAs($tutor)->delete(route('posts.destroy', $post))->assertRedirect(route('posts.index'));

        $this->assertModelMissing($post);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_student_cannot_create_lessons(): void
    {
        $student = $this->userWithRole('student');

        $this->actingAs($student)->get('/posts')->assertDontSee('New lesson');
        $this->actingAs($student)->get('/posts/create')->assertForbidden();
        $this->actingAs($student)->post('/posts', $this->validData())->assertForbidden();
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_admin_can_edit_and_delete_any_lesson(): void
    {
        $admin = $this->userWithRole('admin');
        $post = Post::factory()->for($this->userWithRole('tutor'))->create();

        $this->actingAs($admin)->get(route('posts.show', $post))->assertSee('Edit')->assertSee('Delete');
        $this->actingAs($admin)->get(route('posts.edit', $post))->assertOk();
        $this->actingAs($admin)->delete(route('posts.destroy', $post))->assertRedirect(route('posts.index'));

        $this->assertModelMissing($post);
    }
}
