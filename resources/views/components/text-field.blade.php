@props(['name', 'label', 'type' => 'text', 'default' => ''])

@php
    // パスワードは画面に戻さない。配列が送られてきた場合の old() は空として扱う
    $value = $type === 'password' ? '' : old($name, $default);
    $value = is_string($value) ? $value : '';
@endphp

<div @class(['field', 'has-error' => $errors->has($name)])>
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ $value }}" required aria-describedby="{{ $name }}-error" aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" {{ $attributes }}>
    <x-field-error :name="$name" />
</div>
