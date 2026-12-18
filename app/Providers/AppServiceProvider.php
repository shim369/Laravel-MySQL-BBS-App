<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        // 投稿・編集・削除の連続送信を抑える
        RateLimiter::for('post-writes', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));

        // パスワードの総当たりと、アカウントの大量作成を抑える
        RateLimiter::for('login', function (Request $request) {
            $email = $request->input('email');

            return [
                Limit::perMinute(5)->by('account:'.Str::lower(is_string($email) ? $email : '').'|'.$request->ip()),
                Limit::perMinute(20)->by('ip:'.$request->ip()),
            ];
        });
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('password-reset', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        // 確認メールを送り続けて、他人の受信箱を埋めるのを防ぐ
        RateLimiter::for('verification', fn (Request $request) => [
            Limit::perMinute(3)->by('minute:'.$request->user()?->id),
            Limit::perHour(10)->by('hour:'.$request->user()?->id),
        ]);

        ResetPassword::toMailUsing(fn (User $user, string $token) => $this->actionMail('パスワードの再設定', [
            'name' => $user->name,
            'intro' => 'パスワードの再設定を受け付けました。新しいパスワードを設定してください。',
            'action' => 'パスワードを再設定する',
            'url' => route('password.reset', ['token' => $token, 'email' => $user->email]),
            'minutes' => config('auth.passwords.users.expire'),
            'outro' => '心当たりがない場合は、このメールを無視してください。パスワードは変わりません。',
        ]));

        VerifyEmail::toMailUsing(fn (User $user, string $url) => $this->actionMail('メールアドレスの確認', [
            'name' => $user->name,
            'intro' => 'ご登録ありがとうございます。メールアドレスを確認してください。',
            'action' => 'メールアドレスを確認する',
            'url' => $url,
            'minutes' => config('auth.verification.expire', 60),
            'outro' => '心当たりがない場合は、リンクを開かずに、このメールを無視してください。',
        ]));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function actionMail(string $subject, array $data): MailMessage
    {
        return (new MailMessage)
            ->subject('【'.config('app.name').'】'.$subject)
            ->view(['mail.action', 'mail.action-text'], $data);
    }
}
