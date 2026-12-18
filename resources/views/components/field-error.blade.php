@props(['name'])

<div class="error" id="{{ $name }}-error" role="alert" @if (! $errors->has($name)) hidden @endif>
    <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="9" fill="#E5533D"/><path d="M10 5.5v5.5M10 14v.5" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
    <span>{{ $errors->first($name) }}</span>
</div>
