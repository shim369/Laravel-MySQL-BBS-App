<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_reset_the_password_with_the_mailed_link_only_once(): void
    {
        $user = User::factory()->create(['email' => 'user@example.com', 'name' => '<b>山田</b>']);
        $url = $this->requestLink($user);

        $this->get($url)->assertOk()->assertSee('user@example.com');

        $input = $this->resetInput($user, basename((string) parse_url($url, PHP_URL_PATH)));
        $this->post(route('password.update'), $input)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        $this->assertGuest();

        $this->post(route('password.update'), ['password' => 'another-one', 'password_confirmation' => 'another-one'] + $input)
            ->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_response_does_not_reveal_whether_the_account_exists(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        foreach ([$user->email, 'nobody@example.com'] as $email) {
            $this->post(route('password.email'), ['email' => $email])
                ->assertRedirect(route('login'))
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', '登録済みの場合は、再設定用のメールが届きます');
        }

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
        Notification::assertCount(1);
    }

    public function test_invalid_expired_or_foreign_tokens_are_rejected(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), $this->resetInput($user, 'wrong'))->assertSessionHasErrors('email');
        $this->post(route('password.update'), $this->resetInput($other, $token))->assertSessionHasErrors('email');

        $this->travel(61)->minutes();
        $this->post(route('password.update'), $this->resetInput($user, $token))->assertSessionHasErrors('email');

        $this->assertFalse(Hash::check('new-password', $user->fresh()->password));
        $this->assertFalse(Hash::check('new-password', $other->fresh()->password));
    }

    public function test_existing_sessions_end_when_the_password_changes(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);
        $this->post(route('login'), ['email' => $user->email, 'password' => 'old-password']);
        $this->get(route('posts.create'))->assertOk();

        $user->fresh()->update(['password' => 'new-password']);
        Auth::forgetGuards();

        $this->get(route('posts.create'))->assertRedirect(route('login'));
    }

    public function test_requests_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('password.email'), ['email' => "user{$i}@example.com"])->assertRedirect();
        }

        $this->post(route('password.email'), ['email' => 'user@example.com'])->assertTooManyRequests();
    }

    public function test_malformed_input_does_not_cause_errors(): void
    {
        $this->get(route('password.reset', ['token' => 'x', 'email' => ['a']]))->assertOk();
        $this->post(route('password.email'), ['email' => ['a']])->assertSessionHasErrors('email');
        $this->post(route('password.update'), ['token' => ['a'], 'email' => ['a'], 'password' => ['a']])
            ->assertSessionHasErrors(['token', 'email', 'password']);
    }

    private function requestLink(User $user): string
    {
        Notification::fake();
        $this->post(route('password.email'), ['email' => $user->email]);

        $url = '';
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user, &$url) {
            $mail = $notification->toMail($user);
            $url = $mail->viewData['url'];
            $html = (string) $mail->render();

            $this->assertStringContainsString(e($url), $html);
            $this->assertStringNotContainsString($user->name, $html);

            return true;
        });

        return $url;
    }

    /**
     * @return array<string, string>
     */
    private function resetInput(User $user, string $token): array
    {
        return [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ];
    }
}
