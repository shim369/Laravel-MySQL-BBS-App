<x-layout title="Reset password - BBS">
    <x-auth-form
        :action="route('password.update')"
        heading="Reset password"
        lead="新しいパスワードを入力してください。"
        submit="Reset password"
        aside-title="Almost there."
        aside-text="変更すると、ほかの端末でのログインは無効になります。"
    >
        <input type="hidden" name="token" value="{{ $token }}">
        <x-text-field name="email" label="Email" type="email" :default="request()->query('email')" maxlength="255" autocomplete="username" />
        <x-text-field name="password" label="New password（8文字以上）" type="password" minlength="8" maxlength="72" autocomplete="new-password" autofocus />
        <x-text-field name="password_confirmation" label="New password（確認）" type="password" minlength="8" maxlength="72" autocomplete="new-password" />

        <x-slot:switch>リンクの期限が切れた方は <a href="{{ route('password.request') }}">もう一度申し込む</a></x-slot:switch>
    </x-auth-form>
</x-layout>
