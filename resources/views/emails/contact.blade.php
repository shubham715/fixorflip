<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Request</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            padding: 40px;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            max-width: 600px;
            margin: 0 auto;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo img {
            height: 60px;
        }
        h2 {
            color: #0d6efd;
            margin-bottom: 20px;
            text-align: center;
        }
        .info {
            line-height: 1.7;
        }
        .info strong {
            display: inline-block;
            width: 100px;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="CRM">
        </div>
        <h2>New Contact Request</h2>
        <div class="info">
            <p><strong>Name:</strong> {{ $contact->name }}</p>
            <p><strong>Email:</strong> {{ $contact->email }}</p>
            <p><strong>Mobile:</strong> {{ $contact->contact }}</p>
            <p><strong>Subject:</strong> {{ $contact->subject }}</p>
            <p><strong>Message:</strong> {{ $contact->message ?: '—' }}</p>
            <p><strong>Submitted on:</strong> {{ \Carbon\Carbon::parse($contact->created_on)->format('d M Y, h:i A') }}</p>
        </div>
    </div>
</body>
</html>
