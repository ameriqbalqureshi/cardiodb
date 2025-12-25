<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4f46e5;
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 8px 8px;
        }
        .field {
            margin-bottom: 20px;
        }
        .label {
            font-weight: bold;
            color: #4b5563;
            display: block;
            margin-bottom: 5px;
        }
        .value {
            background-color: white;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
        .message-box {
            background-color: white;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0;">New Contact Form Message</h2>
    </div>
    
    <div class="content">
        <div class="field">
            <span class="label">From:</span>
            <div class="value">{{ $contactName }}</div>
        </div>

        <div class="field">
            <span class="label">Email:</span>
            <div class="value">
                <a href="mailto:{{ $contactEmail }}" style="color: #4f46e5; text-decoration: none;">
                    {{ $contactEmail }}
                </a>
            </div>
        </div>

        <div class="field">
            <span class="label">Subject:</span>
            <div class="value">{{ $contactSubject }}</div>
        </div>

        <div class="field">
            <span class="label">Message:</span>
            <div class="message-box">{{ $contactMessage }}</div>
        </div>

        <div class="footer">
            <p>This message was sent from the {{ config('app.name') }} contact form.</p>
            <p>Sent on {{ now()->format('F d, Y \a\t h:i A') }}</p>
        </div>
    </div>
</body>
</html>
