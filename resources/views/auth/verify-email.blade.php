<x-layout title="Verify email - BBS">
    <x-auth-form
        :action="route('verification.send')"
        heading="Verify your email"
        :lead="'投稿するには、'.$email.' の確認が必要です。確認メールのリンクを開いてください。'"
        submit="Send email"
        aside-title="Check your inbox."
        aside-text="メールが見つからないときは、迷惑メールフォルダーも確認してください。"
    >
        <x-slot:switch>確認メールが届いていない方や、リンクの期限が切れた方は、ボタンを押すと新しいメールが届きます。<br>アドレスを間違えた方は、ログアウトして登録し直してください。</x-slot:switch>
    </x-auth-form>
</x-layout>
