@php
    $messages = [
        '403' => 'この操作をする権限がありません。編集・削除できるのは自分の投稿だけです。',
        '404' => 'ページまたは投稿が見つかりません。',
        '419' => 'ページの有効期限が切れました。戻って再読み込みしてから、もう一度お試しください。',
        '429' => '短い時間に操作が集中しました。しばらく待ってから、もう一度お試しください。',
        '500' => 'サーバーでエラーが発生しました。時間をおいて、もう一度お試しください。',
        '503' => 'ただいまメンテナンス中です。',
    ];
    $code = trim($__env->yieldContent('code'));
@endphp

<x-layout :title="$code.' - BBS'" :show-nav="false">
    <main class="container container--narrow error-page">
        <div class="lottie" data-lottie="empty" aria-hidden="true"></div>
        <h1>{{ $code }}</h1>
        <p>{{ $messages[$code] ?? 'エラーが発生しました。' }}</p>
        <a class="btn btn--primary btn--lg" href="{{ route('posts.index') }}">Back to posts</a>
    </main>
</x-layout>
