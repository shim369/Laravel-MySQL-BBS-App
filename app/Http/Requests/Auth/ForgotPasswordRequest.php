<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Auth\Concerns\LowercasesEmail;
use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    use LowercasesEmail;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return ['email' => ['bail', 'required', 'string', 'max:255', 'email']];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['email.*' => 'メールアドレスを正しく入力してください'];
    }
}
