<x-guest-layout>

    <div class="gz-heading">
        <h1>WELCOME BACK</h1>
        <p>Sign in to continue your gaming journey.</p>
    </div>

    <x-auth-session-status class="gz-status" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="gz-form">
        @csrf

        <!-- Email -->
        <div class="gz-field">
            <label for="email">EMAIL ADDRESS</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autofocus
                autocomplete="username"
            >
            @error('email')
                <p class="gz-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="gz-field">
            <label for="password">PASSWORD</label>

            <div class="gz-password-wrapper">
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >

                <button
                    type="button"
                    class="gz-toggle-password"
                    onclick="togglePassword('password', this)"
                    aria-label="Show password"
                    aria-pressed="false"
                >
                    <svg class="gz-eye-icon" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            @error('password')
                <p class="gz-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember and Forgot -->
        <div class="gz-options">
            <label class="gz-remember">
                <input type="checkbox" name="remember">
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="gz-forgot">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Button -->
        <button type="submit" class="gz-login-btn">
            LOG IN
        </button>

    </form>

    <!-- Registration -->
    <div class="gz-register">
        <p>Don't have an account?</p>
        <a href="{{ route('register') }}">Create Account</a>
    </div>

    <style>
        .gz-password-wrapper {
            position: relative;
            width: 100%;
        }

        .gz-password-wrapper input {
            width: 100%;
            padding-right: 50px;
        }

        .gz-toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            padding: 0;
            border: none;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            transition: color .2s ease;
        }

        .gz-toggle-password:hover {
            color: #8b7cff;
        }

        .gz-eye-icon {
            width: 21px;
            height: 21px;
        }
    </style>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            button.setAttribute('aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

            button.setAttribute('aria-pressed', String(isPassword));

            button.innerHTML = isPassword
                ? `<svg class="gz-eye-icon" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                     <path d="M3 3l18 18"/>
                     <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                     <path d="M9.9 5.2A11 11 0 0112 5c6.5 0 10 7 10 7a15 15 0 01-4 4.8"/>
                     <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 004-.8"/>
                   </svg>`
                : `<svg class="gz-eye-icon" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                     <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                     <circle cx="12" cy="12" r="3"/>
                   </svg>`;
        }
    </script>

</x-guest-layout>
