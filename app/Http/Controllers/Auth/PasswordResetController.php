<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('auth.forgot-password');
    }

    public function email(ForgotPasswordRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        // 登録の有無が文言や応答時間から分からないよう、応答を返した後に送り、結果は画面に出さない
        defer(fn () => Password::sendResetLink($credentials));

        return redirect()->route('login')->with('status', '登録済みの場合は、再設定用のメールが届きます');
    }

    public function edit(string $token): View
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function update(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset($request->validated(), function (User $user, string $password) {
            $user->password = $password;
            $user->setRememberToken(Str::random(60));
            // メールのリンクを開けたので、アドレスの確認も済んだものとする
            $user->email_verified_at ??= now();
            $user->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => 'リンクの有効期限が切れているか、メールアドレスが違います。もう一度再設定を申し込んでください',
            ]);
        }

        return redirect()->route('login')->with('status', 'パスワードを変更しました');
    }
}
