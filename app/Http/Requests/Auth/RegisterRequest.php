<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:50'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email', 'unique:users'],
            // bcrypt が使うのは先頭の72バイトまでのため、上限を72文字にする
            'password' => ['bail', 'required', 'string', 'min:8', 'max:72', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => '名前は必須です',
            'name.string' => '名前を正しく入力してください',
            'name.max' => ':max 文字以内で入力してください',
            'email.required' => 'メールアドレスは必須です',
            'email.string' => 'メールアドレスを正しく入力してください',
            'email.email' => 'メールアドレスを正しく入力してください',
            'email.max' => ':max 文字以内で入力してください',
            'email.unique' => 'このメールアドレスは登録できません',
            'password.required' => 'パスワードは必須です',
            'password.string' => 'パスワードを正しく入力してください',
            'password.min' => ':min 文字以上入力してください',
            'password.max' => ':max 文字以内で入力してください',
            'password.confirmed' => '確認用のパスワードと一致しません',
        ];
    }
}
