<?php

namespace App\Http\Requests\Auth\Concerns;

trait ValidatesNewPassword
{
    /**
     * @return list<string>
     */
    protected function newPasswordRules(): array
    {
        // bcrypt が使うのは先頭の72バイトまでのため、上限を72文字にする
        return ['bail', 'required', 'string', 'min:8', 'max:72', 'confirmed'];
    }

    /**
     * @return array<string, string>
     */
    protected function newPasswordMessages(): array
    {
        return [
            'password.required' => 'パスワードは必須です',
            'password.string' => 'パスワードを正しく入力してください',
            'password.min' => ':min 文字以上入力してください',
            'password.max' => ':max 文字以内で入力してください',
            'password.confirmed' => '確認用のパスワードと一致しません',
        ];
    }
}
