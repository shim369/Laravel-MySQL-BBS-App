<?php

namespace App\Http\Requests\Auth\Concerns;

use Illuminate\Support\Str;

trait LowercasesEmail
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }
}
