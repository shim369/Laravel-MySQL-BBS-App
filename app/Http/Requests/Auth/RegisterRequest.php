<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Auth\Concerns\LowercasesEmail;
use App\Http\Requests\Auth\Concerns\ValidatesNewPassword;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    use LowercasesEmail, ValidatesNewPassword;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:50'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email', 'unique:users'],
            'password' => $this->newPasswordRules(),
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
            ...$this->newPasswordMessages(),
        ];
    }
}
