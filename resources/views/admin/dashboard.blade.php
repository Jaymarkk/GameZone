<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameZone Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #0b0f19;
            color: #e5e7eb;
        }

        * { box-sizing: border-box; }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: 250px;
            background: #111827;
            border-right: 1px solid #1f2937;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            min-height: 100vh;
        }

        .admin-brand {
            font-size: 25px;
            font-weight: 800;
            color: #a78bfa;
            padding: 10px 12px 30px;
            letter-spacing: 1px;
        }

        .admin-brand span { color: #22d3ee; }

        .admin-nav-label {
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            text-decoration: none;
            color: #9ca3af;
            font-size: 14px;
            border-radius: 10px;
            transition: .2s;
        }

        .admin-nav-link:hover,
        .admin-nav-link.active {
            background: #27213e;
            color: #c4b5fd;
        }

        .admin-nav-link.active {
            border: 1px solid #493879;
        }

        .admin-nav-link .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        /* LOGOUT */
        .admin-sidebar-bottom {
            margin-top: auto;
            padding-top: 30px;
        }

        .admin-logout {
            width: 100%;
            border: none;
            background: #1f2937;
            color: #f87171;
            padding: 13px 15px;
            border-radius: 10px;
            cursor: pointer;
            text-align: left;
            font-size: 14px;
            transition: .2s;
        }

        .admin-logout:hover { background: #3b1e28; }

        /* MAIN */
        .admin-main {
            flex: 1;
            min-width: 0;
            padding: 30px 35px;
        }

        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #1f2937;
            padding-bottom: 22px;
            margin-bottom: 30px;
            gap: 20px;
        }

        .admin-topbar h1 {
            font-size: 24px;
            margin: 0;
            font-weight: 700;
            color: #f9fafb;
        }

        .admin-topbar p {
            font-size: 13px;
            color: #9ca3af;
            margin: 7px 0 0;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: white;
            background: linear-gradient(135deg, #7c3aed, #2563eb);
        }

        .admin-user-name {
            font-size: 14px;
            font-weight: 600;
            color: #f3f4f6;
        }

        .admin-user-role {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }

        /* WELCOME */
        .admin-welcome {
            padding: 27px;
            border: 1px solid #312e81;
            border-radius: 16px;
            background: linear-gradient(120deg, #17152b, #111827);
            margin-bottom: 28px;
        }

        .admin-welcome h2 {
            margin: 0;
            font-size: 23px;
            color: #c4b5fd;
        }

        .admin-welcome p {
            margin: 10px 0 0;
            color: #9ca3af;
            font-size: 14px;
        }

        /* CARDS */
        .admin-section-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 18px;
            color: #f3f4f6;
        }

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .admin-card {
            display: block;
            text-decoration: none;
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            padding: 22px;
            transition: .2s;
            color: inherit;
        }

        .admin-card:hover {
            transform: translateY(-3px);
            border-color: #4c1d95;
            background: #151c2b;
        }

        .admin-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .admin-card-label {
            font-size: 13px;
            color: #9ca3af;
        }

        .admin-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .purple {
            background: #2e1b50;
            color: #c4b5fd;
        }

        .blue {
            background: #172e51;
            color: #93c5fd;
        }

        .cyan {
            background: #123744;
            color: #67e8f9;
        }

        .pink {
            background: #46243c;
            color: #f9a8d4;
        }

        .admin-card-value {
            font-size: 30px;
            font-weight: 800;
            color: #f9fafb;
            margin-top: 22px;
        }

        .admin-card-description {
            font-size: 12px;
            color: #6b7280;
            margin-top: 8px;
        }

        /* LOWER PANEL */
        .admin-panel {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            margin-top: 28px;
            padding: 24px;
        }

        .admin-panel h3 {
            margin: 0;
            font-size: 17px;
            color: #f3f4f6;
        }

        .admin-panel p {
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.7;
        }

        .admin-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #67e8f9;
            font-size: 13px;
            background: #12313b;
            padding: 9px 13px;
            border-radius: 8px;
            margin-top: 8px;
        }

        .admin-status-dot {
            width: 8px;
            height: 8px;
            background: #22d3ee;
            border-radius: 50%;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .admin-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }

            .admin-sidebar {
                width: 100%;
                padding: 15px;
                min-height: auto;
            }

            .admin-brand { padding: 10px 10px 20px; }

            .admin-nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-sidebar-bottom { padding-top: 15px; }

            .admin-main { padding: 20px; }

            .admin-topbar { align-items: flex-start; }
        }

        @media (max-width: 480px) {
            .admin-stats { grid-template-columns: 1fr; }

            .admin-topbar h1 { font-size: 20px; }

            .admin-welcome h2 { font-size: 19px; }

            .admin-user-name { display: none; }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="admin-brand">
            GAME<span>ZONE</span>
        </div>

        <div class="admin-nav-label">ADMIN MENU</div>

        <nav class="admin-nav">

            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link active">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('admin.players.index') }}" class="admin-nav-link">
                <span class="nav-icon">👥</span>
                Players
            </a>

            <a href="{{ route('admin.games.index') }}" class="admin-nav-link">
                <span class="nav-icon">🎮</span>
                Games
            </a>

            <a href="{{ route('admin.leaderboard') }}" class="admin-nav-link">
                <span class="nav-icon">🏆</span>
                Leaderboard
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="admin-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-logout">
                    ↪ &nbsp; Log Out
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <!-- TOP BAR -->
        <header class="admin-topbar">

            <div>
                <h1>Admin Dashboard</h1>
                <p>Manage and monitor your GameZone platform.</p>
            </div>

            <div class="admin-user">
                <div class="admin-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="admin-user-name">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="admin-user-role">
                        Administrator
                    </div>
                </div>
            </div>

        </header>

        <!-- WELCOME -->
        <section class="admin-welcome">
            <h2>Welcome back, {{ Auth::user()->name }}!</h2>
            <p>Here's an overview of your GameZone administration panel.</p>
        </section>

        <!-- OVERVIEW -->
        <h3 class="admin-section-title">Platform Overview</h3>

        <section class="admin-stats">

            <!-- TOTAL PLAYERS -->
            <a href="{{ route('admin.players.index') }}" class="admin-card">
                <div class="admin-card-top">
                    <span class="admin-card-label">Total Players</span>
                    <div class="admin-card-icon purple">👥</div>
                </div>

                <div class="admin-card-value">
                    {{ number_format($totalPlayers) }}
                </div>

                <div class="admin-card-description">
                    Registered player accounts · View players
                </div>
            </a>

            <!-- TOTAL GAMES -->
            <a href="{{ route('admin.games.index') }}" class="admin-card">
                <div class="admin-card-top">
                    <span class="admin-card-label">Total Games</span>
                    <div class="admin-card-icon blue">🎮</div>
                </div>

                <div class="admin-card-value">
                    {{ number_format($totalGames) }}
                </div>

                <div class="admin-card-description">
                    Games available on platform · Manage games
                </div>
            </a>

            <!-- LEADERBOARD -->
            <a href="{{ route('admin.leaderboard') }}" class="admin-card">
                <div class="admin-card-top">
                    <span class="admin-card-label">Leaderboard</span>
                    <div class="admin-card-icon cyan">🏆</div>
                </div>

                <div class="admin-card-value">
                    —
                </div>

                <div class="admin-card-description">
                    Score tracking not yet connected · View leaderboard
                </div>
            </a>

            <!-- ADMINISTRATORS -->
            <div class="admin-card">
                <div class="admin-card-top">
                    <span class="admin-card-label">Administrators</span>
                    <div class="admin-card-icon pink">🛡️</div>
                </div>

                <div class="admin-card-value">
                    {{ number_format($totalAdmins) }}
                </div>

                <div class="admin-card-description">
                    Admin accounts registered
                </div>
            </div>

        </section>

        <!-- SYSTEM PANEL -->
        <section class="admin-panel">

            <h3>System Status</h3>

            <p>
                GameZone administration panel is running.
                Your player and game statistics are connected
                to the database. Use the administration menu
                to manage players and games.
            </p>

            <div class="admin-status">
                <span class="admin-status-dot"></span>
                Admin panel active
            </div>

        </section>

    </main>

</div>

</body>
</html>