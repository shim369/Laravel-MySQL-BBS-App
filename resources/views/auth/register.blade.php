<x-layout title="Sign up - BBS">
    <x-auth-form
        :action="route('register')"
        heading="Sign up"
        lead="名前は投稿者名として公開されます。メールアドレスは公開されません。"
        submit="Sign up"
        aside-title="Join the board."
        aside-text="登録後に届くメールのリンクを開くと、投稿を始められます。"
    >
        <x-text-field name="name" label="Name" maxlength="50" autocomplete="nickname" autofocus />
        <x-text-field name="email" label="Email" type="email" maxlength="255" autocomplete="username" />
        <x-text-field name="password" label="Password（8文字以上）" type="password" minlength="8" maxlength="72" autocomplete="new-password" />
        <x-text-field name="password_confirmation" label="Password（確認）" type="password" minlength="8" maxlength="72" autocomplete="new-password" />

        <x-slot:switch>登録済みの方は <a href="{{ route('login') }}">ログイン</a></x-slot:switch>
    </x-auth-form>
</x-layout>
