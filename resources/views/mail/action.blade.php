<!DOCTYPE html>
<html lang="ja">
<body style="margin: 0; padding: 32px 16px; background: #F5F4FF; color: #1B1A2E; font-family: sans-serif; font-size: 15px; line-height: 1.8;">
    <div style="max-width: 520px; margin: 0 auto; padding: 32px; border-radius: 16px; background: #FFFFFF;">
        <p>{{ $name }} さん</p>
        <p>{{ $intro }}<br>下のボタンは{{ $minutes }}分間有効です。</p>
        <p style="margin: 28px 0;"><a href="{{ $url }}" style="display: inline-block; padding: 12px 24px; border-radius: 12px; background: #6C5CE7; color: #FFFFFF; font-weight: bold; text-decoration: none;">{{ $action }}</a></p>
        <p>ボタンが開けないときは、次のURLをブラウザに貼り付けてください。<br><span style="word-break: break-all;">{{ $url }}</span></p>
        <p style="color: #55536E;">{{ $outro }}</p>
    </div>
</body>
</html>
