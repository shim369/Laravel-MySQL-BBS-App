<x-layout title="Log in - BBS">
    <x-auth-form
        :action="route('login')"
        heading="Log in"
        lead="ログインすると、投稿と自分の投稿の編集・削除ができます。"
        submit="Log in"
        aside-title="Welcome back."
        aside-text="投稿を読むだけなら、ログインは不要です。"
    >
        <x-text-field name="email" label="Email" type="email" autocomplete="username" autofocus />
        <x-text-field name="password" label="Password" type="password" autocomplete="current-password" />

        <x-slot:switch>アカウントがない方は <a href="{{ route('register') }}">新規登録</a><br>パスワードを忘れた方は <a href="{{ route('password.request') }}">再設定</a></x-slot:switch>
    </x-auth-form>
</x-layout>
