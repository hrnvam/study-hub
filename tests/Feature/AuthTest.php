<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_login_and_register_pages_load(): void
    {
        $this->get('/login')->assertOk()->assertSee('Log in');
        $this->get('/register')->assertOk()->assertSee('Create an account');
    }

    public function test_new_user_registers_as_student_with_profile(): void
    {
        $this->post('/register', [
            'name' => 'Olena',
            'email' => 'olena@example.com',
            'password' => 'secret-pass-123',
            'password_confirmation' => 'secret-pass-123',
        ])->assertRedirect(route('posts.index'));

        $user = User::where('email', 'olena@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('student', $user->role->name);
        $this->assertNotNull($user->profile);
    }

    public function test_registration_is_validated(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'a',
            'password_confirmation' => 'b',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_user_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['role_id' => Role::where('name', 'tutor')->value('id')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('posts.index'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('posts.index'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
