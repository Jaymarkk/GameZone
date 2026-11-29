
<x-guest-layout>

    <div class="gz-heading">
        <h1>CREATE ACCOUNT</h1>
        <p>Join GameZone and start your gaming journey.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="gz-form">
        @csrf

        <!-- Name -->
        <div class="gz-field">
            <label for="name">PLAYER NAME</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your player name"
                required
                autofocus
                autocomplete="name"
            >

            @error('name')
                <p class="gz-error">{{ $message }}</p>
            @enderror
        </div>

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
                placeholder="Create a password"
                required
                autocomplete="new-password"
            >

            @error('password')
                <p class="gz-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="gz-field">
            <label for="password_confirmation">CONFIRM PASSWORD</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Confirm your password"
                required
                autocomplete="new-password"
            >
        </div>

        <!-- Register Button -->
        <button type="submit" class="gz-login-btn">
            CREATE ACCOUNT
        </button>

    </form>

    <!-- Login Link -->
    <div class="gz-register">
        <p>Already have an account?</p>

        <a href="{{ route('login') }}">
            Back to Login
        </a>
    </div>

</x-guest-layout>
