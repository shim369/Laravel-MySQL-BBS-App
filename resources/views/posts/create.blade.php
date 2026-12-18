<x-layout title="Add New Post - BBS">
    <main class="container">
        <a class="back-link" href="{{ route('posts.index') }}"><span>←</span> Back to posts</a>

        <x-post-form
            :action="route('posts.store')"
            :cancel="route('posts.index')"
            heading="Add New Post"
            lead="タイトルと本文を入力して投稿しましょう。"
            submit="Post"
            aside-title="Write freely."
            aside-text="入力中はペンが速く動き、投稿すると完了アニメーションが再生されます。"
            done-title="Posted!"
            done-text="投稿を保存しています…"
        />
    </main>
</x-layout>
