<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reply to Your Message</title>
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
        .original-message {
            background: #f8f9fa;
            border-left: 4px solid #e0e0e0;
            padding: 15px;
            margin: 20px 0;
            color: #666;
        }
        .reply-box {
            background: #fff;
            border: 1px solid #667eea;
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
            <h1>{{ config('app.name') }}</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Reply to Your Message</p>
        </div>
        
        <div class="content">
            <p>Hello {{ $contactMessage->name }},</p>
            <p>Thank you for contacting us. Here is our response to your inquiry:</p>
            
            <h3 style="color: #667eea;">Our Reply</h3>
            <div class="reply-box">
                {{ $contactMessage->admin_reply }}
            </div>
            
            <div class="original-message">
                <p style="margin: 0 0 10px 0; font-weight: bold; color: #333;">Your Original Message:</p>
                <p style="margin: 5px 0;"><strong>Subject:</strong> {{ $contactMessage->subject }}</p>
                <p style="margin: 5px 0;"><strong>Date:</strong> {{ $contactMessage->created_at->format('F d, Y') }}</p>
                <p style="margin: 15px 0 5px 0;">{{ $contactMessage->message }}</p>
            </div>
            
            <p style="margin-top: 30px;">
                If you have any further questions, please feel free to reply to this email or contact us again through our website.
            </p>
            
            <center>
                <a href="{{ route('contact') }}" class="button">
                    Contact Us Again
                </a>
            </center>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>
                <a href="{{ route('home') }}" style="color: #667eea; text-decoration: none;">Visit our website</a>
            </p>
        </div>
    </div>
</body>
</html>