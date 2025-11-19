<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Salary Slip from {{ env('APP_NAME') }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        
        body {
            font-family: 'Poppins', Arial, sans-serif;
            line-height: 1.6;
            color: #555;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #888;
            padding: 30px 20px;
            text-align: center;
        }
        .logo {
            max-height: 50px;
            margin-bottom: 15px;
        }
        .header h1 {
            color: #ffffff;
            font-size: 26px;
            font-weight: 600;
            margin: 0;
        }
        .content {
            padding: 30px;
        }
        h2 {
            color: #322372;
            font-size: 22px;
            margin-top: 0;
            margin-bottom: 20px;
        }
        p {
            margin-bottom: 20px;
            font-size: 15px;
        }
        .details-box {
            background-color: #f9f9f9;
            border-left: 4px solid #f8861b;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 4px 4px 0;
        }
        .detail-row {
            display: flex;
            margin-bottom: 12px;
        }
        .detail-label {
            font-weight: 600;
            color: #322372;
            width: 150px;
        }
        .detail-value {
            flex: 1;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .button {
            display: inline-block;
            padding: 14px 30px;
            background-color: #f8861b;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .button:hover {
            background-color: #e07717;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .security-note {
            background-color: #fff8f0;
            border: 1px solid #ffe0b2;
            padding: 15px;
            border-radius: 4px;
            margin: 25px 0;
            font-size: 14px;
        }
        .security-note strong {
            color: #f8861b;
        }
        .footer {
            background-color: #f5f5f5;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
        .highlight {
            color: #f8861b;
            font-weight: 600;
        }
        .admin-info {
            font-size: 14px;
            color: #666;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            @if(env('APP_LOGO'))
                <img src="{{ env('APP_LOGO') }}" alt="{{ env('APP_NAME') }}" class="logo">
            @endif
            <h1>Your Salary Slip</h1>
        </div>
        
        <div class="content">
            <h2>Hello {{ $user->name }},</h2>
            
            <p>We're pleased to provide you with your salary slip for {{ date('F Y', strtotime($salarySlip->salary_date)) }}. Please find the attached document for your records.</p>
            
            <div class="details-box">
                <div class="detail-row">
                    <div class="detail-label">Employee Name:</div>
                    <div class="detail-value">{{ $user->name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Employee ID:</div>
                    <div class="detail-value">{{ $user->employee_id ?? 'N/A' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Salary Period:</div>
                    <div class="detail-value">{{ date('F Y', strtotime($salarySlip->salary_date)) }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">File Name:</div>
                    <div class="detail-value">{{ basename($salarySlip->file_path) }}</div>
                </div>
            </div>
            
            <div class="button-container">
                <a href="{{ url('/') }}" class="button">Access Employee Portal</a>
            </div>
            
            <p>If you have any questions about your salary slip or need assistance, please contact the HR department.</p>
            
            <p>Best regards,<br>
            <strong>{{ env('APP_NAME') }} Medicos HR Department</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ env('APP_NAME') }}. This document is confidential and intended only for the employee.</p>
        </div>
    </div>
</body>
</html>