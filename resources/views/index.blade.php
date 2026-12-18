<x-layout title="BBS" show-new-post>
    <main>
        <section class="hero">
            <div class="container">
                <div class="hero__text">
                    <span class="badge">Laravel × MySQL</span>
                    <h1>Share ideas,<br>one post at a time.</h1>
                    <p>思いついたことを、タイトルと本文だけで気軽に投稿できるシンプルな掲示板です。</p>
                    <div class="hero__actions">
                        <a class="btn btn--dark btn--lg" href="{{ route('posts.create') }}">Write a post</a>
                        <a class="btn btn--ghost btn--lg" href="#latest">Browse posts</a>
                    </div>
                </div>
                <div class="hero__art">
                    <div class="lottie" data-lottie="hero-chat" role="img" aria-label="吹き出しが浮かぶアニメーション"></div>
                </div>
            </div>
        </section>

        <section class="posts" id="latest" aria-labelledby="latest-title">
            <div class="container">
                <div class="posts__head">
                    <div>
                        <h2 id="latest-title">Latest posts</h2>
                        <p class="posts__meta" id="post-count" aria-live="polite">新しい順 · {{ $posts->count() }} posts</p>
                    </div>
                    <label class="search">
                        <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><circle cx="8" cy="8" r="5.5" fill="none" stroke="#6B6987" stroke-width="1.8"/><path d="M12.5 12.5L16 16" stroke="#6B6987" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <span class="visually-hidden">投稿を検索</span>
                        <input type="search" id="post-search" placeholder="Search posts" autocomplete="off">
                    </label>
                </div>

                <ul class="post-grid" id="post-list">
                    @foreach ($posts as $post)
                        <li class="reveal tint-{{ $loop->index % 3 + 1 }}">
                            <a class="post-card" href="{{ route('posts.show', $post) }}">
                                <div class="post-card__top"><span class="post-card__no">{{ sprintf('%02d', $post->id) }}</span><time datetime="{{ $post->created_at?->toDateString() }}">{{ $post->created_at?->format('Y.m.d') }}</time></div>
                                <h3>{{ $post->title }}</h3>
                                <p>{{ Str::limit($post->body, 80) }}</p>
                                <span class="post-card__author">by {{ $post->user->name ?? 'ゲスト' }}</span>
                                <span class="post-card__more">Read more <span>→</span></span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="empty" id="empty-state" @if ($posts->isNotEmpty()) hidden @endif>
                    <div class="lottie" data-lottie="empty" data-autoplay="false" aria-hidden="true"></div>
                    <h3 data-empty-title>No posts yet</h3>
                    <p data-empty-text>まだ投稿がありません。最初の投稿をしてみましょう。</p>
                    <a class="btn btn--primary" href="{{ route('posts.create') }}">Write the first post</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">Laravel × MySQL BBS · built with Laravel 13</div>
    </footer>
</x-layout>
