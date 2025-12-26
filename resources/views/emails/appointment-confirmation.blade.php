<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .email-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .info-row {
            margin: 15px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .label {
            font-weight: bold;
            color: #667eea;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Appointment Confirmation</h1>
        </div>
        <div class="content">
            <p>Dear {{ $appointment->name }},</p>
            
            <p>Thank you for booking an appointment with MentorHub! We have received your request and will get back to you within 24 hours.</p>
            
            <h3>Your Appointment Details:</h3>
            
            <div class="info-row">
                <span class="label">Name:</span> {{ $appointment->name }}
            </div>
            
            <div class="info-row">
                <span class="label">Email:</span> {{ $appointment->email }}
            </div>
            
            <div class="info-row">
                <span class="label">Phone:</span> {{ $appointment->phone }}
            </div>
            
            <div class="info-row">
                <span class="label">Company/Startup:</span> {{ $appointment->company }}
            </div>
            
            <div class="info-row">
                <span class="label">Message:</span><br>
                {{ $appointment->message }}
            </div>
            
            <p>Our team will review your request and reach out to you shortly to confirm your appointment and discuss the next steps.</p>
            
            <p>If you have any urgent questions, please don't hesitate to contact us.</p>
            
            <p>Best regards,<br>
            <strong>The MentorHub Team</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} MentorHub. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
