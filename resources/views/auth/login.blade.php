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
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >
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

</x-guest-layout>
