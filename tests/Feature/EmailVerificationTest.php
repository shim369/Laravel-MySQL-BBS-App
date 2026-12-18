<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_verifies_with_the_mailed_link_and_returns_to_the_requested_page(): void
    {
        Notification::fake();
        $this->get(route('posts.create'))->assertRedirect(route('login'));
        $this->post(route('register'), [
            'name' => '<b>山田</b>',
            'email' => 'yamada@example.com',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
        ])->assertRedirect(route('verification.notice'));

        $user = User::sole();
        $this->assertFalse($user->hasVerifiedEmail());
        $this->get(route('verification.notice'))->assertOk()->assertSee('yamada@example.com');

        $url = '';
        Notification::assertSentToTimes($user, VerifyEmail::class, 1);
        Notification::assertSentTo($user, VerifyEmail::class, function (VerifyEmail $notification) use ($user, &$url) {
            $mail = $notification->toMail($user);
            $url = $mail->viewData['url'];
            $html = (string) $mail->render();

            $this->assertStringContainsString(e($url), $html);
            $this->assertStringNotContainsString($user->name, $html);

            return true;
        });

        $this->get($url)->assertRedirect(route('posts.create'))->assertSessionHas('status', 'メールアドレスを確認しました');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->get(route('posts.create'))->assertOk();
        $this->get(route('verification.notice'))->assertRedirect(route('posts.index'));
    }

    public function test_unverified_user_can_read_but_not_write(): void
    {
        $user = User::factory()->unverified()->create();
        $post = Post::factory()->for($user)->create(['title' => '元のタイトル']);
        $this->actingAs($user);

        $this->get(route('posts.index'))->assertOk();
        $this->get(route('posts.show', $post))->assertOk();
        // 確認機能を付ける前に登録した人にはまだ送っていないため、「送りました」とは書かない
        $this->get(route('verification.notice'))->assertOk()->assertSee($user->email)->assertDontSee('送りました');

        $input = ['title' => 'タイトル', 'body' => '本文'];
        $this->get(route('posts.create'))->assertRedirect(route('verification.notice'));
        $this->get(route('posts.edit', $post))->assertRedirect(route('verification.notice'));
        $this->post(route('posts.store'), $input)->assertRedirect(route('verification.notice'));
        $this->patch(route('posts.update', $post), $input)->assertRedirect(route('verification.notice'));
        $this->delete(route('posts.destroy', $post))->assertRedirect(route('verification.notice'));

        $this->assertSame(['元のタイトル'], Post::pluck('title')->all());
    }

    public function test_tampered_expired_and_foreign_links_are_rejected(): void
    {
        $user = User::factory()->unverified()->create();
        $other = User::factory()->unverified()->create();
        $valid = $this->link($user, $user->email);

        // 未ログインで開いた場合は、確認せずにログインを求める
        $this->get($valid)->assertRedirect(route('login'));

        $this->actingAs($user);
        foreach ([$valid.'x', $this->link($other, $other->email), $this->link($user, 'old@example.com')] as $url) {
            $this->get($url)->assertRedirect(route('verification.notice'))->assertSessionHas('status', 'このリンクは使えません');
        }

        $this->travel(61)->minutes();
        $this->get($valid)->assertRedirect(route('verification.notice'));

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->assertFalse($other->fresh()->hasVerifiedEmail());
    }

    public function test_mail_can_be_resent_with_a_rate_limit(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();
        $this->actingAs($user);

        for ($i = 0; $i < 3; $i++) {
            $this->post(route('verification.send'))->assertRedirect(route('verification.notice'));
        }
        $this->post(route('verification.send'))->assertTooManyRequests();

        Notification::assertSentToTimes($user, VerifyEmail::class, 3);
    }

    public function test_resetting_the_password_also_verifies_the_address(): void
    {
        $user = User::factory()->unverified()->create();

        $this->post(route('password.update'), [
            'token' => Password::createToken($user),
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('login'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    private function link(User $user, string $email): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($email),
        ]);
    }
}
