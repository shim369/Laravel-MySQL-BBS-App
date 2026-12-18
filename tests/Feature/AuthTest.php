<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private const REGISTRATION = [
        'name' => '山田',
        'email' => 'Yamada@Example.com',
        'password' => 'correct-horse',
        'password_confirmation' => 'correct-horse',
    ];

    public function test_user_can_register_and_the_password_is_hashed(): void
    {
        $this->get(route('register'))->assertOk();
        $this->post(route('register'), self::REGISTRATION)->assertRedirect(route('verification.notice'));

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('yamada@example.com', $user->email);
        $this->assertTrue(Hash::check('correct-horse', $user->password));
        $this->get(route('register'))->assertRedirect(route('posts.index'));
    }

    public function test_invalid_registration_is_rejected(): void
    {
        User::factory()->create(['email' => 'used@example.com']);

        foreach ([
            'name' => ['x'],
            'email' => 'USED@example.com',
            'password' => 'short',
        ] as $field => $value) {
            $this->from(route('register'))->followingRedirects()
                ->post(route('register'), [$field => $value] + self::REGISTRATION)
                ->assertOk()->assertSee('has-error')->assertDontSee('correct-horse');
        }

        $this->from(route('register'))
            ->post(route('register'), ['password_confirmation' => 'different'] + self::REGISTRATION)
            ->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_can_log_in_and_returns_to_the_requested_page(): void
    {
        $user = User::factory()->create(['email' => 'user@example.com', 'password' => 'correct-horse']);

        $this->get(route('posts.create'))->assertRedirect(route('login'));
        $before = session()->getId();
        $this->post(route('login'), ['email' => 'User@Example.com', 'password' => 'correct-horse'])
            ->assertRedirect(route('posts.create'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($before, session()->getId());

        $this->post(route('logout'))->assertRedirect(route('posts.index'));
        $this->assertGuest();
    }

    public function test_login_failure_does_not_reveal_whether_the_account_exists(): void
    {
        User::factory()->create(['email' => 'user@example.com', 'password' => 'correct-horse']);

        foreach (['user@example.com', 'nobody@example.com'] as $email) {
            $this->from(route('login'))->post(route('login'), ['email' => $email, 'password' => 'wrong'])
                ->assertSessionHasErrors(['email' => 'メールアドレスまたはパスワードが違います']);
        }

        $this->post(route('login'), ['email' => ['x'], 'password' => ['x']])->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        User::factory()->create(['email' => 'user@example.com', 'password' => 'correct-horse']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => 'user@example.com', 'password' => 'wrong'])->assertRedirect();
        }

        $this->post(route('login'), ['email' => 'user@example.com', 'password' => 'correct-horse'])->assertTooManyRequests();
        $this->assertGuest();
    }
}
