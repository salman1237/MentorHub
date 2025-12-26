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
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
            margin: 10px 0;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-confirmed {
            background: #d1fae5;
            color: #065f46;
        }
        .status-completed {
            background: #dbeafe;
            color: #1e40af;
        }
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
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
            <h1>Appointment Status Updated</h1>
        </div>
        <div class="content">
            <p>Dear {{ $appointment->name }},</p>
            
            <p>We wanted to inform you that the status of your appointment has been updated.</p>
            
            <div style="text-align: center; margin: 20px 0;">
                @if($oldStatus)
                    <span class="status-badge status-{{ $oldStatus }}">{{ ucfirst($oldStatus) }}</span>
                    <span style="margin: 0 10px;">→</span>
                @endif
                <span class="status-badge status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
            </div>

            @if($appointment->status == 'confirmed')
                <p><strong>Great news!</strong> Your appointment has been confirmed. We will contact you soon with further details.</p>
            @elseif($appointment->status == 'completed')
                <p><strong>Thank you!</strong> Your appointment has been completed. We hope you had a great experience with MentorHub.</p>
            @elseif($appointment->status == 'cancelled')
                <p>Your appointment has been cancelled. If you have any questions or would like to reschedule, please contact us.</p>
            @else
                <p>Your appointment is currently pending. We will review it and get back to you shortly.</p>
            @endif
            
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
                <span class="label">Company:</span> {{ $appointment->company }}
            </div>
            
            <div class="info-row">
                <span class="label">Status:</span> <strong>{{ ucfirst($appointment->status) }}</strong>
            </div>
            
            <div class="info-row">
                <span class="label">Submitted:</span> {{ $appointment->created_at->format('F d, Y H:i A') }}
            </div>
            
            <p>If you have any questions, please don't hesitate to contact us.</p>
            
            <p>Best regards,<br>
            <strong>The MentorHub Team</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} MentorHub. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
