<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
        }
        .info-box p {
            margin: 5px 0;
        }
        .label {
            font-weight: bold;
            color: #667eea;
        }
        .message-box {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 20px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 New Message</h1>
        </div>
        
        <div class="content">
            <p>Hello Admin,</p>
            <p>You have received a new message from the contact form on {{ config('app.name') }}.</p>
            
            <div class="info-box">
                <p><span class="label">From:</span> {{ $contactMessage->name }}</p>
                <p><span class="label">Email:</span> {{ $contactMessage->email }}</p>
                <p><span class="label">Subject:</span> {{ $contactMessage->subject }}</p>
                <p><span class="label">Date:</span> {{ $contactMessage->created_at->format('F d, Y h:A') }}</p>
            </div>
            
            <h3>Message:</h3>
            <div class="message-box">
                {{ $contactMessage->message }}
            </div>
            
            <center>
                <a href="{{ route('admin.contacts.show', $contactMessage->id) }}" class="button">
                    View & Reply in Dashboard
                </a>
            </center>
            
            <p style="margin-top: 30px; color: #666; font-size: 14px;">
                You can reply to this message directly from your admin dashboard.
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>This is an automated notification from your contact form.</p>
        </div>
    </div>
</body>
</html>