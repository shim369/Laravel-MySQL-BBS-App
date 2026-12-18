@props([
    'action',
    'method' => 'POST',
    'post' => null,
    'heading',
    'lead',
    'submit',
    'cancel',
    'asideTitle',
    'asideText',
    'doneTitle',
    'doneText',
])

@php
    // 配列が送られてきた場合の old() は文字列ではないため、空として扱う
    $oldTitle = old('title', $post?->title);
    $oldBody = old('body', $post?->body);
    $oldTitle = is_string($oldTitle) ? $oldTitle : '';
    $oldBody = is_string($oldBody) ? $oldBody : '';
@endphp

<div class="compose">
    <form class="compose__form" action="{{ $action }}" method="post" data-post-form novalidate>
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div>
            <h1>{{ $heading }}</h1>
            <p class="compose__lead">{{ $lead }}</p>
        </div>

        <div @class(['field', 'has-error' => $errors->has('title')])>
            <label class="field__label" for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ $oldTitle }}" data-max="{{ \App\Http\Requests\PostRequest::TITLE_MAX }}" aria-describedby="title-error" aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}">
            <x-field-error name="title" />
        </div>

        <div @class(['field', 'has-error' => $errors->has('body')])>
            <label class="field__label" for="body">Body <span class="field__count" data-count>{{ mb_strlen($oldBody) }} 文字</span></label>
            {{-- textarea の直後の改行は1つ無視されるため、先頭に改行を入れて本文の改行を守る --}}
            <textarea id="body" name="body" rows="8" data-max="{{ \App\Http\Requests\PostRequest::BODY_MAX }}" aria-describedby="body-error" aria-invalid="{{ $errors->has('body') ? 'true' : 'false' }}">{{ "\n".$oldBody }}</textarea>
            <x-field-error name="body" />
        </div>

        <div class="compose__buttons">
            <a class="btn btn--ghost btn--lg" href="{{ $cancel }}">Cancel</a>
            <button class="btn btn--primary btn--lg" type="submit">
                <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M2 8l12-6-4 13-2.5-5z" fill="#fff"/></svg>
                {{ $submit }}
            </button>
        </div>
    </form>

    <aside class="compose__aside">
        <div class="lottie" data-lottie="writing" aria-hidden="true"></div>
        <div>
            <h2>{{ $asideTitle }}</h2>
            <p>{{ $asideText }}</p>
        </div>
    </aside>
</div>

<div class="modal" id="success-modal" hidden>
    <div class="modal__box" role="dialog" aria-modal="true" aria-labelledby="success-title">
        <div class="lottie lottie--lg" data-lottie="success" data-loop="false" data-autoplay="false" aria-hidden="true"></div>
        <h2 id="success-title">{{ $doneTitle }}</h2>
        <p>{{ $doneText }}</p>
    </div>
</div>
