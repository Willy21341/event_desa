<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $subject ?? 'Notifikasi' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .container {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
        }

        .header {
            background-color: #435ebe;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px 5px 0 0;
            margin: -20px -20px 20px;
        }

        .button {
            display: inline-block;
            background-color: #435ebe;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>{{ $subject ?? 'Pemberitahuan Penting' }}</h2>
        </div>

        <div class="content">
            <p>{!! $message !!}</p>

            @if(isset($buttonUrl) && isset($buttonText))
            <div style="text-align: center; margin-top: 25px;">
                <a href="{{ $buttonUrl }}" class="button" target="_blank">{{ $buttonText }}</a>
            </div>
            @endif
        </div>

        <div class="footer">
            <p>Email ini dikirim secara otomatis. Mohon jangan membalas email ini.</p>
            <p>&copy; {{ date('Y') }} Event Desa - Semua hak dilindungi undang-undang.</p>
        </div>
    </div>
</body>

</html>