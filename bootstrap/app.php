<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // APP_URL 以外のホスト名を名乗るリクエストを拒否する (local 環境を除く)
        $middleware->trustHosts(subdomains: false);

        // パスワードが変わったら、ほかの端末のログインを無効にする
        $middleware->authenticateSessions();

        $middleware->redirectUsersTo(fn () => route('posts.index'));

        $middleware->prepend(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
