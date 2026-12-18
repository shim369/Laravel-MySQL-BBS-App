<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('posts.index');
        }

        return view('auth.verify-email', ['email' => $request->user()->email]);
    }

    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = $request->user();

        // ほかの人のアカウント宛てのリンクや、期限切れ・書き換えられたリンクは受け付けない
        $isValid = $request->hasValidSignature()
            && hash_equals((string) $user->getKey(), $id)
            && hash_equals(sha1($user->getEmailForVerification()), $hash);

        if (! $isValid) {
            return redirect()
                ->route($user->hasVerifiedEmail() ? 'posts.index' : 'verification.notice')
                ->with('status', 'このリンクは使えません');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return redirect()->intended(route('posts.index'))->with('status', 'メールアドレスを確認しました');
    }

    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('posts.index');
        }

        defer(fn () => $user->sendEmailVerificationNotification());

        return redirect()->route('verification.notice')->with('status', '確認メールを送りました');
    }
}
