<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Inquiry: {{ $data['subject'] ?? 'New Message' }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f6f7f8;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #2b3445;
            line-height: 1.6;
        }
        table {
            border-spacing: 0;
            border-collapse: collapse;
        }
        td {
            padding: 0;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f6f7f8;
            padding: 30px 0;
        }
        .main {
            background-color: #ffffff;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
        }
        .header {
            background-color: #1a4d2e;
            padding: 28px 36px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 22px;
            margin: 0;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .header p {
            color: #d1e7dd;
            margin: 6px 0 0 0;
            font-size: 13px;
        }
        .content {
            padding: 32px 36px;
        }
        .badge {
            display: inline-block;
            background-color: #e8f5e9;
            color: #1a4d2e;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 24px;
            border: 1px solid #eef2f5;
            border-radius: 8px;
            overflow: hidden;
        }
        .info-table td {
            padding: 12px 16px;
            font-size: 14px;
            border-bottom: 1px solid #eef2f5;
        }
        .info-table tr:last-child td {
            border-bottom: none;
        }
        .info-label {
            width: 30%;
            font-weight: 600;
            color: #4a5568;
            background-color: #fafbfc;
        }
        .info-value {
            width: 70%;
            color: #1a202c;
        }
        .message-box {
            background-color: #fcfdfd;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #1a4d2e;
            border-radius: 6px;
            padding: 18px 20px;
            margin-bottom: 24px;
            font-size: 15px;
            color: #2d3748;
            white-space: pre-wrap;
            line-height: 1.7;
        }
        .btn-reply {
            display: inline-block;
            background-color: #1a4d2e;
            color: #ffffff !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 24px;
            border-radius: 8px;
            text-align: center;
        }
        .footer {
            background-color: #fafbfc;
            border-top: 1px solid #e9ecef;
            padding: 20px 36px;
            text-align: center;
            font-size: 12px;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main" align="center" role="presentation">
            <tr>
                <td class="header">
                    <h1>{{ $storeName }}</h1>
                    <p>Website Contact Form Notification</p>
                </td>
            </tr>
            <tr>
                <td class="content">
                    <span class="badge">New Contact Inquiry</span>
                    <h2 style="font-size: 18px; color: #1a202c; margin-top: 0; margin-bottom: 18px;">
                        {{ $data['subject'] ?? 'Website Inquiry' }}
                    </h2>

                    <table class="info-table" role="presentation">
                        <tr>
                            <td class="info-label">Visitor Name</td>
                            <td class="info-value"><strong>{{ $data['name'] ?? '—' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="info-label">Email Address</td>
                            <td class="info-value">
                                <a href="mailto:{{ $data['email'] }}" style="color: #1a4d2e; font-weight: 500;">
                                    {{ $data['email'] ?? '—' }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="info-label">Phone Number</td>
                            <td class="info-value">{{ !empty($data['phone']) ? $data['phone'] : 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Subject</td>
                            <td class="info-value">{{ $data['subject'] ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Submitted At</td>
                            <td class="info-value">{{ $data['submitted_at'] ?? now()->toDayDateTimeString() }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">IP Address</td>
                            <td class="info-value">{{ $data['ip'] ?? '—' }}</td>
                        </tr>
                    </table>

                    <div style="font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">
                        Message Content:
                    </div>
                    <div class="message-box">{{ $data['message'] ?? 'No message provided.' }}</div>

                    <div style="text-align: center; margin-top: 24px;">
                        <a href="mailto:{{ $data['email'] }}?subject={{ rawurlencode('Re: ' . ($data['subject'] ?? 'Inquiry')) }}" class="btn-reply">
                            Reply to {{ $data['name'] ?? 'Visitor' }}
                        </a>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="footer">
                    <p style="margin: 0 0 6px 0;">This email was sent automatically from the contact form on <strong>{{ $storeName }}</strong>.</p>
                    @if(!empty($storeAddress))
                        <p style="margin: 0 0 4px 0;">{{ $storeAddress }}</p>
                    @endif
                    @if(!empty($storePhone))
                        <p style="margin: 0;">Phone: {{ $storePhone }}</p>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
