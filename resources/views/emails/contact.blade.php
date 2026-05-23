<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">

<h2 style="color: #1e40af; border-bottom: 2px solid #1e40af; padding-bottom: 8px;">
    New message from ComicHub
</h2>

<table style="width: 100%; margin: 20px 0;">
    <tr>
        <td style="padding: 8px 0; color: #6b7280; width: 80px;"><b>From:</b></td>
        <td style="padding: 8px 0;">
            @if(auth()->user())
                {{ auth()->user()->name }} ({{ auth()->user()->email }})
            @else
                Anonymous
            @endif
        </td>
    </tr>
    <tr>
        <td style="padding: 8px 0; color: #6b7280;"><b>Date:</b></td>
        <td style="padding: 8px 0;">{{ now()->format('d M Y à H:i') }}</td>
    </tr>
</table>

<div style="background: #f9fafb; border-left: 4px solid #1e40af; padding: 16px; border-radius: 4px; margin-top: 16px;">
    <p style="margin: 0; line-height: 1.6;">{{ $question }}</p>
</div>

<p style="color: #9ca3af; font-size: 12px; margin-top: 30px;">
    This message was sent via the ComicHub contact page.
</p>

</body>
</html>
