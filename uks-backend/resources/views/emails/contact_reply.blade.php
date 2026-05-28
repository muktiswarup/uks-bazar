<!DOCTYPE html>
<html>
<head>
    <title>Contact Reply</title>
</head>
<body>
    <h2>Hello {{ $contactMessage->name }},</h2>
    <p>Thank you for contacting us. Regarding your message about "<strong>{{ $contactMessage->subject }}</strong>":</p>
    <p><em>"{{ $contactMessage->message }}"</em></p>
    <hr>
    <p><strong>Our Reply:</strong></p>
    <p>{{ $contactMessage->reply }}</p>
    <hr>
    <p>Best regards,<br>UKsBazar Team</p>
</body>
</html>
