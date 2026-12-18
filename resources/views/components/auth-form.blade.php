@props(['action', 'heading', 'lead', 'submit', 'asideTitle', 'asideText', 'switch'])

<main class="container">
    <a class="back-link" href="{{ route('posts.index') }}"><span>←</span> Back to posts</a>

    <div class="compose">
        <form class="compose__form" action="{{ $action }}" method="post">
            @csrf

            <div>
                <h1>{{ $heading }}</h1>
                <p class="compose__lead">{{ $lead }}</p>
            </div>

            {{ $slot }}

            <div class="compose__buttons">
                <button class="btn btn--primary btn--lg" type="submit">{{ $submit }}</button>
            </div>

            <p class="compose__switch">{{ $switch }}</p>
        </form>

        <aside class="compose__aside">
            <div class="lottie" data-lottie="hero-chat" aria-hidden="true"></div>
            <div>
                <h2>{{ $asideTitle }}</h2>
                <p>{{ $asideText }}</p>
            </div>
        </aside>
    </div>
</main>
