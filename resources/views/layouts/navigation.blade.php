
<nav x-data="{ open: false }" class="gz-navbar">

    <!-- BRAND -->
    <div class="gz-navbar-inner">

        <a href="{{ route('dashboard') }}" class="gz-navbar-brand">
            <x-application-logo class="gz-navbar-logo" />
        </a>

        <!-- DESKTOP NAVIGATION -->
        <div class="gz-navbar-links">

            <a href="{{ route('dashboard') }}"
               class="gz-navbar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span>⌂</span> Lobby
            </a>

            <a href="{{ route('games') }}"
               class="gz-navbar-link {{ request()->routeIs('games') ? 'active' : '' }}">
                <span>🎮</span> Games
            </a>

            <a href="{{ route('leaderboard') }}"
               class="gz-navbar-link {{ request()->routeIs('leaderboard') ? 'active' : '' }}">
                <span>🏆</span> Leaderboard
            </a>

        </div>

        <!-- USER DROPDOWN -->
        <div class="gz-user-menu" x-data="{ dropdown: false }">

            <button @click="dropdown = !dropdown"
                    @click.outside="dropdown = false"
                    class="gz-user-trigger">

                <span class="gz-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>

                <span class="gz-user-name">
                    {{ Auth::user()->name }}
                </span>

                <span class="gz-dropdown-arrow">⌄</span>
            </button>

            <div x-show="dropdown"
                 x-transition
                 style="display: none;"
                 class="gz-dropdown">

                <div class="gz-dropdown-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ Auth::user()->email }}</small>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="gz-dropdown-link">
                    👤 My Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="gz-dropdown-logout">
                        ↪ Log Out
                    </button>
                </form>

            </div>
        </div>

        <!-- MOBILE MENU BUTTON -->
        <button @click="open = !open" class="gz-mobile-toggle">
            <span x-show="!open">☰</span>
            <span x-show="open">✕</span>
        </button>

    </div>

    <!-- MOBILE NAVIGATION -->
    <div x-show="open"
         x-transition
         style="display: none;"
         class="gz-mobile-menu">

        <a href="{{ route('dashboard') }}"
           class="gz-mobile-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            ⌂ Lobby
        </a>

        <a href="{{ route('games') }}"
           class="gz-mobile-link {{ request()->routeIs('games') ? 'active' : '' }}">
            🎮 Games
        </a>

        <a href="{{ route('leaderboard') }}"
           class="gz-mobile-link {{ request()->routeIs('leaderboard') ? 'active' : '' }}">
            🏆 Leaderboard
        </a>

        <a href="{{ route('profile.edit') }}"
           class="gz-mobile-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            👤 My Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="gz-mobile-logout">
                ↪ Log Out
            </button>
        </form>

    </div>

</nav>
