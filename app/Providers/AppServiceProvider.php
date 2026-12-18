<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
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

        ResetPassword::toMailUsing(function (User $user, string $token) {
            $data = [
                'name' => $user->name,
                'url' => route('password.reset', ['token' => $token, 'email' => $user->email]),
                'minutes' => config('auth.passwords.users.expire'),
            ];

            return (new MailMessage)
                ->subject('【'.config('app.name').'】パスワードの再設定')
                ->view(['mail.reset-password', 'mail.reset-password-text'], $data);
        });
    }
}
