<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | GameZone</title>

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
            justify-content: center;
            align-items: center;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top, #172554 0%, #0b1120 45%, #050816 100%);
            color: white;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 480px;
            background: rgba(15, 23, 42, 0.97);
            border: 1px solid rgba(99, 102, 241, 0.25);
            border-radius: 22px;
            padding: 38px 32px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.45);
        }

        .logo {
            text-align: center;
            font-size: 30px;
            font-weight: 900;
            letter-spacing: 3px;
            margin-bottom: 25px;
        }

        .logo span {
            color: #818cf8;
        }

        .icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.12);
            border: 1px solid rgba(129, 140, 248, 0.3);
            font-size: 32px;
        }

        h1 {
            text-align: center;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .description {
            text-align: center;
            font-size: 14px;
            color: #94a3b8;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .message {
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .error {
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #cbd5e1;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            padding: 14px;
            background: #0b1220;
            border: 1px solid #334155;
            border-radius: 10px;
            color: white;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        input::placeholder {
            color: #64748b;
        }

        input[readonly] {
            color: #a5b4fc;
            background: #111827;
            cursor: default;
        }

        .password-input {
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #818cf8;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .password-hint {
            margin-top: 9px;
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }

        .strength-container {
            margin-top: 10px;
        }

        .strength-bars {
            display: flex;
            gap: 5px;
        }

        .strength-bars div {
            height: 5px;
            flex: 1;
            border-radius: 10px;
            background: #334155;
            transition: 0.3s;
        }

        .strength-text {
            font-size: 12px;
            margin-top: 8px;
            color: #64748b;
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary {
            color: white;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #818cf8;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 12px;
        }

        @media(max-width: 480px) {
            .container {
                padding: 30px 22px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        GAME<span>ZONE</span>
    </div>

    <div class="icon">
        🔐
    </div>

    <h1>Create New Password</h1>

    <p class="description">
        Secure your GameZone account by creating a new password.
        Make sure your password is strong and easy for you to remember.
    </p>

    @if ($errors->any())
        <div class="message error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- PASSWORD RESET TOKEN --}}
        <input type="hidden" name="token" value="{{ $token }}">

        {{-- USER EMAIL --}}
        <div class="field">
            <label for="email">Username / Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $email) }}"
                readonly
                required
            >
        </div>

        {{-- NEW PASSWORD --}}
        <div class="field">
            <label for="password">Create New Password</label>

            <div class="input-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="password-input"
                    placeholder="Enter your new password"
                    required
                    autocomplete="new-password"
                    minlength="8"
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password', this)"
                >
                    SHOW
                </button>
            </div>

            <div class="password-hint">
                Use at least 8 characters with a combination of letters, numbers, or symbols.
            </div>

            <div class="strength-container">
                <div class="strength-bars">
                    <div id="bar1"></div>
                    <div id="bar2"></div>
                    <div id="bar3"></div>
                    <div id="bar4"></div>
                </div>

                <div class="strength-text" id="strengthText">
                    Password strength: Not entered
                </div>
            </div>
        </div>

        {{-- CONFIRM PASSWORD --}}
        <div class="field">
            <label for="password_confirmation">Confirm New Password</label>

            <div class="input-wrapper">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="password-input"
                    placeholder="Confirm your new password"
                    required
                    autocomplete="new-password"
                    minlength="8"
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password_confirmation', this)"
                >
                    SHOW
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            RESET PASSWORD
        </button>

    </form>

    <a href="{{ route('login') }}" class="back-link">
        ← Back to Login
    </a>

    <div class="footer">
        GAMEZONE &copy; {{ date('Y') }} | PLAY • COMPETE • WIN
    </div>

</div>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'HIDE';
        } else {
            input.type = 'password';
            button.textContent = 'SHOW';
        }
    }

    const passwordInput = document.getElementById('password');
    const strengthText = document.getElementById('strengthText');

    const bars = [
        document.getElementById('bar1'),
        document.getElementById('bar2'),
        document.getElementById('bar3'),
        document.getElementById('bar4')
    ];

    passwordInput.addEventListener('input', function () {
        const password = this.value;
        let score = 0;

        if (password.length >= 8) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        score = Math.min(score, 4);

        bars.forEach(bar => {
            bar.style.background = '#334155';
        });

        if (password.length === 0) {
            strengthText.textContent = 'Password strength: Not entered';
            strengthText.style.color = '#64748b';
            return;
        }

        let color = '';
        let label = '';

        if (score <= 1) {
            color = '#ef4444';
            label = 'Weak';
        } else if (score === 2) {
            color = '#f97316';
            label = 'Fair';
        } else if (score === 3) {
            color = '#eab308';
            label = 'Good';
        } else {
            color = '#10b981';
            label = 'Strong';
        }

        for (let i = 0; i < score; i++) {
            bars[i].style.background = color;
        }

        strengthText.textContent = 'Password strength: ' + label;
        strengthText.style.color = color;
    });
</script>

</body>
</html>