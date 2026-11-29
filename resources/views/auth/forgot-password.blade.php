
<x-guest-layout>

    <div class="gz-heading">
        <h1>RESET PASSWORD</h1>
        <p>Forgot your password? Enter your email and we'll send you a reset link.</p>
    </div>

    <x-auth-session-status class="gz-status mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="gz-form">
        @csrf

        <!-- Email -->
        <div class="gz-field">
            <label for="email">EMAIL ADDRESS</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your registered email"
                required
                autofocus
                autocomplete="email"
            >

            @error('email')
                <p class="gz-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit -->
        <button type="submit" class="gz-login-btn">
            SEND RESET LINK
        </button>
    </form>

    <!-- Back to Login -->
    <div class="gz-register">
        <p>Remember your password?</p>

        <a href="{{ route('login') }}">
            Back to Login
        </a>
    </div>

</x-guest-layout>
