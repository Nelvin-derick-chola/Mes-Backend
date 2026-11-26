<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background-color: #f3f4f6;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .email-wrapper {
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        /* Header Section */
        .header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 32px 24px;
            text-align: center;
            border-bottom: 4px solid #22c55e;
        }
        
        .logo {
            max-width: 180px;
            height: auto;
            margin-bottom: 16px;
        }
        
        .header h1 {
            color: #ffffff;
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }
        
        .header p {
            color: #94a3b8;
            font-size: 14px;
            margin-top: 8px;
        }
        
        /* Content Section */
        .content {
            padding: 32px 24px;
        }
        
        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .message-card {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #22c55e;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .info-label {
            width: 100px;
            font-weight: 600;
            color: #4b5563;
        }
        
        .info-value {
            flex: 1;
            color: #1f2937;
            word-break: break-word;
        }
        
        .info-value a {
            color: #22c55e;
            text-decoration: none;
        }
        
        .info-value a:hover {
            text-decoration: underline;
        }
        
        .message-content {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 16px;
            margin-top: 8px;
            border: 1px solid #e5e7eb;
            font-style: italic;
            line-height: 1.7;
            white-space: pre-wrap;
        }
        
        /* Action Section */
        .action-section {
            background-color: #f0fdf4;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-top: 24px;
        }
        
        .action-section p {
            color: #166534;
            font-size: 14px;
            margin-bottom: 16px;
        }
        
        .reply-button {
            display: inline-block;
            background-color: #22c55e;
            color: white;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
        }
        
        .reply-button:hover {
            background-color: #16a34a;
        }
        
        /* Footer Section */
        .footer {
            background-color: #f8fafc;
            padding: 24px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        
        .footer p {
            color: #6b7280;
            font-size: 12px;
            margin: 8px 0;
        }
        
        .footer .company-info {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
        }
        
        .social-links {
            margin-top: 16px;
        }
        
        .social-links a {
            color: #6b7280;
            text-decoration: none;
            margin: 0 8px;
            font-size: 12px;
        }
        
        .social-links a:hover {
            color: #22c55e;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 4px;
            }
            
            .header {
                padding: 24px 16px;
            }
            
            .content {
                padding: 24px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="email-wrapper">
            <!-- Header with Logo -->
            <div class="header">
                <img src="{{ $message->embed(public_path('images/MES-logo.png')) }}" alt="Mercury Express Logistics" class="logo">
                <h1>New Contact Message</h1>
                <p>Someone has reached out through your website</p>
            </div>
            
            <!-- Content Section -->
            <div class="content">
                <div class="greeting">
                    Hello Mercury Express Team,
                </div>
                
                <p style="margin-bottom: 20px;">You have received a new message from the website contact form. Here are the details:</p>
                
                <div class="message-card">
                    <div class="info-row">
                        <div class="info-label">From:</div>
                        <div class="info-value">{{ $contact->name }}</div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Email:</div>
                        <div class="info-value">
                            <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                        </div>
                    </div>
                    
                    @if($contact->phone)
                    <div class="info-row">
                        <div class="info-label">Phone:</div>
                        <div class="info-value">
                            <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                        </div>
                    </div>
                    @endif
                    
                    <div class="info-row">
                        <div class="info-label">Subject:</div>
                        <div class="info-value">{{ $contact->subject }}</div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Message:</div>
                        <div class="info-value">
                            <div class="message-content">
                                {{ $contact->message }}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Section -->
                <div class="action-section">
                    <p>📬 Ready to respond to this inquiry?</p>
                    <a href="mailto:{{ $contact->email }}?subject=RE: {{ urlencode($contact->subject) }}" class="reply-button">
                        Reply to {{ $contact->name }}
                    </a>
                </div>
            </div>
            
            <!-- Footer Section -->
            <div class="footer">
                <p><strong>Mercury Express Logistics</strong></p>
                <p>Plot 6392 Dundudza Chididza Road, Longacres, Lusaka, Zambia</p>
                <p>📞 +260 971 269 390-29 | ✉️ enquiries@mercury.co.zm</p>
                
                <div class="social-links">
                    <a href="#">Facebook</a> •
                    <a href="#">Twitter</a> •
                    <a href="#">LinkedIn</a> •
                    <a href="#">Instagram</a>
                </div>
                
                <div class="company-info">
                    <p style="font-size: 11px; color: #9ca3af;">
                        This email was sent from your website contact form. Please do not reply to this automated message.
                    </p>
                    <p style="font-size: 11px; color: #9ca3af;">
                        Submitted on {{ $contact->created_at->format('F j, Y \a\t g:i A') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>