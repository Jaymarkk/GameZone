
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - GameZone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #0b1120;
            color: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .verification-container {
            width: 100%;
            max-width: 480px;
            background: #111827;
            border: 1px solid #263247;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 0 40px rgba(124, 58, 237, 0.08);
        }

        .brand {
            text-align: center;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .brand span {
            color: #22d3ee;
        }

        .brand .game {
            color: #a78bfa;
        }

        .icon {
            width: 75px;
            height: 75px;
            margin: 25px auto;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: rgba(124, 58, 237, 0.15);
            border: 1px solid rgba(167, 139, 250, 0.3);
            font-size: 32px;
        }

        h1 {
            text-align: center;
            font-size: 25px;
            margin-bottom: 15px;
            color: #f8fafc;
        }

        .description {
            text-align: center;
            color: #9ca3af;
            line-height: 1.7;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .email {
            color: #22d3ee;
            font-weight: bold;
            word-break: break-word;
        }

        .success-message {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
            padding: 13px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
        }

        .button {
            display: block;
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 14px;
            background: linear-gradient(90deg, #7c3aed, #06b6d4);
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: .2s;
        }

        .button:hover {
            opacity: .85;
            transform: translateY(-1px);
        }

        .logout-button {
            width: 100%;
            margin-top: 12px;
            padding: 13px;
            border-radius: 10px;
            border: 1px solid #374151;
            background: #1f2937;
            color: #9ca3af;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #374151;
            color: #fff;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 25px;
        }
    </style>
</head>
<body>

    <div class="verification-container">

        <div class="brand">
            <span class="game">GAME</span><span>ZONE</span>
        </div>

        <div class="icon">✉️</div>

        <h1>Verify Your Email</h1>

        <p class="description">
            Thanks for joining GameZone! Before you start playing,
            please verify your email address by clicking the link
            we sent to your email.
        </p>

        <p class="description">
            Verification email sent to:<br>
            <span class="email">{{ auth()->user()->email }}</span>
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="success-message">
                A new verification link has been sent to your email!
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="button">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                Log Out
            </button>
        </form>

        <div class="footer">
            © {{ date('Y') }} GameZone. All rights reserved.
        </div>

    </div>

</body>
</html>
