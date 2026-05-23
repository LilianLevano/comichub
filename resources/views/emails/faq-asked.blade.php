<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">

<h2 style="color: #1e40af; border-bottom: 2px solid #1e40af; padding-bottom: 8px;">
    New question on ComicHub
</h2>

<table style="width: 100%; margin: 20px 0;">
    <tr>
        <td style="padding: 8px 0; color: #6b7280; width: 100px;"><b>From:</b></td>
        <td style="padding: 8px 0;">{{ $faq->user->name }}</td>
    </tr>
    <tr>
        <td style="padding: 8px 0; color: #6b7280;"><b>Category:</b></td>
        <td style="padding: 8px 0;">{{ $faq->category->name }}</td>
    </tr>
    <tr>
        <td style="padding: 8px 0; color: #6b7280;"><b>Date:</b></td>
        <td style="padding: 8px 0;">{{ now()->format('d M Y à H:i') }}</td>
    </tr>
</table>

<div style="background: #f9fafb; border-left: 4px solid #1e40af; padding: 16px; border-radius: 4px; margin-top: 16px;">
    <p style="margin: 0; line-height: 1.6;">{{ $faq->question }}</p>
</div>

<a href="{{ route('admin.faqs.edit', $faq->id) }}"
   style="display: inline-block; margin-top: 24px; background: #1e40af; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 14px;">
    Answer in the admin panel →
</a>

<p style="color: #9ca3af; font-size: 12px; margin-top: 30px;">
    This notification was sent automatically by ComicHub.
</p>

</body>
</html>
