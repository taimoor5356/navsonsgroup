<h2>New contact form submission</h2>
<table cellpadding="6" style="border-collapse: collapse; font-family: Arial, sans-serif;">
    <tr><td><strong>Name</strong></td><td>{{ $contactMessage->name }}</td></tr>
    <tr><td><strong>Email</strong></td><td>{{ $contactMessage->email }}</td></tr>
    <tr><td><strong>Phone</strong></td><td>{{ $contactMessage->phone }}</td></tr>
    <tr><td><strong>Subject</strong></td><td>{{ $contactMessage->subject }}</td></tr>
</table>
<p><strong>Message:</strong></p>
<p style="white-space: pre-line;">{{ $contactMessage->message }}</p>
<hr>
<p style="color:#888;font-size:12px;">Received {{ $contactMessage->created_at->format('d M Y, H:i') }} from IP {{ $contactMessage->ip_address }}</p>
