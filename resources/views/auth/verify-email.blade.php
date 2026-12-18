<x-layout title="Verify email - BBS">
    <x-auth-form
        :action="route('verification.send')"
        heading="Verify your email"
        :lead="$email.' に確認メールを送りました。メールのリンクを開くと、投稿できるようになります。'"
        submit="Resend email"
        aside-title="Check your inbox."
        aside-text="メールが届かないときは、迷惑メールフォルダーも確認してください。"
    >
        <x-slot:switch>アドレスを間違えた方は、ログアウトして登録し直してください。</x-slot:switch>
    </x-auth-form>
</x-layout>
