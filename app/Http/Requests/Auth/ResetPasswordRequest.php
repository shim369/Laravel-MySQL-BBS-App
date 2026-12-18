<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Auth\Concerns\LowercasesEmail;
use App\Http\Requests\Auth\Concerns\ValidatesNewPassword;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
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
            'token' => ['bail', 'required', 'string'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email'],
            'password' => $this->newPasswordRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.*' => 'メールアドレスを正しく入力してください',
            ...$this->newPasswordMessages(),
        ];
    }
}
