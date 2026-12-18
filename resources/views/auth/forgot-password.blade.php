<x-layout title="Forgot password - BBS">
    <x-auth-form
        :action="route('password.email')"
        heading="Forgot password"
        lead="登録したメールアドレスに、再設定用のリンクを送ります。"
        submit="Send link"
        aside-title="No worries."
        aside-text="メールが届かないときは、迷惑メールフォルダーも確認してください。"
    >
        <x-text-field name="email" label="Email" type="email" maxlength="255" autocomplete="username" autofocus />

        <x-slot:switch><a href="{{ route('login') }}">ログイン</a>に戻る</x-slot:switch>
    </x-auth-form>
</x-layout>
