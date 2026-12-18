<x-layout title="Edit Post - BBS">
    <main class="container">
        <a class="back-link" href="{{ route('posts.show', $post) }}"><span>←</span> Back to post</a>

        <x-post-form
            :action="route('posts.update', $post)"
            method="PATCH"
            :post="$post"
            :cancel="route('posts.show', $post)"
            heading="Edit Post"
            lead="内容を書き換えて保存しましょう。"
            submit="Update"
            aside-title="Polish it up."
            aside-text="入力中はペンが速く動き、保存すると完了アニメーションが再生されます。"
            done-title="Updated!"
            done-text="変更を保存しています…"
        />
    </main>
</x-layout>
