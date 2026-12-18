<x-layout :title="$post->title.' - BBS'" show-new-post>
    <main class="container container--narrow">
        <a class="back-link" href="{{ route('posts.index') }}"><span>←</span> Back to posts</a>

        <article class="article">
            <header class="article__head">
                <div class="lottie" data-lottie="paper-plane" aria-hidden="true"></div>
                <div class="article__meta">
                    <span class="article__no">#{{ sprintf('%02d', $post->id) }}</span>
                    <time datetime="{{ $post->created_at?->toIso8601String() }}">{{ $post->created_at?->format('Y.m.d H:i') }}</time>
                    <span class="article__author">by {{ $post->user->name ?? 'ゲスト' }}</span>
                </div>
                <h1>{{ $post->title }}</h1>
            </header>

            <div class="article__body">
                <p>{{ $post->body }}</p>
            </div>

            <footer class="article__foot">
                <small>Last updated {{ $post->updated_at?->format('Y.m.d H:i') }}</small>
                @can('update', $post)
                    <div class="article__actions">
                        <a class="btn btn--ghost" href="{{ route('posts.edit', $post) }}">
                            <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 13l1-4 7-7 3 3-7 7z" fill="none" stroke="#1B1A2E" stroke-width="1.6" stroke-linejoin="round"/></svg>
                            Edit
                        </a>
                        <form action="{{ route('posts.destroy', $post) }}" method="post" id="delete_post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger-soft" type="submit">
                                <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 4h10M6 4V2.5h4V4M4.5 4l.7 9.5h5.6l.7-9.5" fill="none" stroke="#B42318" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Delete
                            </button>
                        </form>
                    </div>
                @endcan
            </footer>
        </article>
    </main>

    @can('delete', $post)
        <div class="modal" id="delete-modal" hidden>
            <div class="modal__box" role="dialog" aria-modal="true" aria-labelledby="delete-title">
                <div class="lottie" data-lottie="delete" data-autoplay="false" aria-hidden="true"></div>
                <h2 id="delete-title">この投稿を削除しますか？</h2>
                <p>削除した投稿は元に戻せません。</p>
                <div class="modal__buttons">
                    <button class="btn btn--ghost btn--lg" type="button" data-close data-autofocus>Cancel</button>
                    <button class="btn btn--danger btn--lg" type="button" data-confirm>Delete</button>
                </div>
            </div>
        </div>
    @endcan
</x-layout>
