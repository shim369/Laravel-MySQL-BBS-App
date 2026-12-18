@props(['title', 'showNewPost' => false, 'showNav' => true])

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600&family=Noto+Sans+JP:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/vendor/lottie_light.min.js" defer></script>
    <script src="/js/lottie-data.js" defer></script>
    <script src="/js/app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a class="logo" href="{{ route('posts.index') }}">
                <svg class="logo__mark" width="36" height="36" viewBox="0 0 36 36" aria-hidden="true"><rect width="36" height="36" rx="11" fill="#6C5CE7"/><path d="M10 13h16v9h-8l-5 4v-4h-3z" fill="#fff"/></svg>
                <span class="logo__text">BBS</span>
            </a>
            @if ($showNav)
                <nav class="nav" aria-label="メイン">
                    @auth
                        <span class="nav__user">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="btn btn--ghost btn--pill" type="submit">Log out</button>
                        </form>
                    @else
                        <a class="btn btn--ghost btn--pill" href="{{ route('login') }}">Log in</a>
                        <a class="btn btn--ghost btn--pill" href="{{ route('register') }}">Sign up</a>
                    @endauth
                    @if ($showNewPost)
                        <a class="btn btn--primary btn--pill" href="{{ route('posts.create') }}">
                            <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 3v10M3 8h10" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                            New post
                        </a>
                    @endif
                </nav>
            @endif
        </div>
    </header>

    {{ $slot }}

    @if (session('status'))
        <div class="toast" id="toast" role="status" aria-live="polite" data-message="{{ session('status') }}" hidden>
            <div class="lottie" data-lottie="success" data-loop="false" data-autoplay="false" aria-hidden="true"></div>
            <span data-toast-text></span>
        </div>
    @endif
</body>
</html>
