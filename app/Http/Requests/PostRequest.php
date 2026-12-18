<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public const TITLE_MIN = 3;

    public const TITLE_MAX = 255;

    public const BODY_MAX = 10000;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * 配列などの文字列でない値は未入力として扱い、改行は画面の文字数と合うように LF にそろえる。
     */
    protected function prepareForValidation(): void
    {
        foreach (['title', 'body'] as $key) {
            $value = $this->input($key);

            $this->merge([
                $key => is_string($value) ? str_replace("\r\n", "\n", $value) : null,
            ]);
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['bail', 'required', 'string', 'min:'.self::TITLE_MIN, 'max:'.self::TITLE_MAX],
            'body' => ['bail', 'required', 'string', 'max:'.self::BODY_MAX],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です',
            'title.min' => ':min 文字以上入力してください',
            'title.max' => ':max 文字以内で入力してください',
            'body.required' => '本文は必須です',
            'body.max' => ':max 文字以内で入力してください',
        ];
    }
}
