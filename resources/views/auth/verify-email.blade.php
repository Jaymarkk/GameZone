<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email | GameZone</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top, #172554 0%, #0b1120 45%, #050816 100%);
            color: #ffffff;
            padding: 20px;
        }

        .verification-container {
            width: 100%;
            max-width: 480px;
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(99, 102, 241, 0.25);
            border-radius: 20px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.45);
        }

        .logo {
            font-size: 30px;
            font-weight: 900;
            letter-spacing: 3px;
            margin-bottom: 10px;
        }

        .logo span {
            color: #818cf8;
        }

        .icon-container {
            width: 85px;
            height: 85px;
            margin: 25px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(99, 102, 241, 0.12);
            border: 1px solid rgba(129, 140, 248, 0.3);
            border-radius: 50%;
            font-size: 38px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 15px;
            font-weight: 800;
        }

        .description {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .email-status {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 25px;
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.6;
        }

        .success-message {
            background: rgba(16, 185, 129, 0.10);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .btn {
            display: block;
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }

        .logout-btn {
            margin-top: 12px;
            background: transparent;
            color: #94a3b8;
            border: 1px solid #334155;
        }

        .logout-btn:hover {
            background: #1e293b;
            color: white;
        }

        .footer {
            margin-top: 25px;
            color: #64748b;
            font-size: 12px;
        }

        @media(max-width: 480px) {
            .verification-container {
                padding: 30px 22px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="verification-container">

        <div class="logo">
            GAME<span>ZONE</span>
        </div>

        <div class="icon-container">
            ✉
        </div>

        <h1>Verify Your Email</h1>

        <p class="description">
            Welcome to GameZone! Before you start playing,
            please verify your email address by clicking the
            verification link we sent to your inbox.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="success-message">
                A new verification link has been sent to your email address.
            </div>
        @endif

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="email-status">
            <strong>Check your inbox</strong><br>
            If you haven't received the email, check your spam
            folder or request a new verification link below.
        </div>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="btn btn-primary">
                RESEND VERIFICATION EMAIL
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn logout-btn">
                LOG OUT
            </button>
        </form>

        <div class="footer">
            GAMEZONE &copy; {{ date('Y') }} | PLAY • COMPETE • WIN
        </div>

    </div>

</body>
</html>