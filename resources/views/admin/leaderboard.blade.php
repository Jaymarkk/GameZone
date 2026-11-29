
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - GameZone Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #0b0f19;
            color: #e5e7eb;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #111827;
            border-right: 1px solid #1f2937;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: #a78bfa;
            padding: 10px 12px 30px;
            letter-spacing: 1px;
        }

        .brand span {
            color: #22d3ee;
        }

        .nav-label {
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-link {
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

        .nav-link:hover,
        .nav-link.active {
            background: #27213e;
            color: #c4b5fd;
        }

        .nav-link.active {
            border: 1px solid #493879;
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 30px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: #1f2937;
            color: #f87171;
            padding: 13px 15px;
            border-radius: 10px;
            cursor: pointer;
            text-align: left;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #3b1e28;
        }

        /* MAIN */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid #1f2937;
            padding-bottom: 22px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 24px;
            margin: 0;
            color: #f9fafb;
        }

        .topbar p {
            font-size: 13px;
            color: #9ca3af;
            margin: 7px 0 0;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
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

        .admin-name {
            font-size: 14px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }

        /* PAGE HEADER */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-size: 22px;
            margin: 0;
        }

        .page-heading p {
            color: #9ca3af;
            font-size: 14px;
            margin-top: 8px;
        }

        .ranking-badge {
            padding: 10px 15px;
            border: 1px solid #493879;
            background: #27213e;
            color: #c4b5fd;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        /* SUMMARY CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            padding: 22px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-label {
            color: #9ca3af;
            font-size: 13px;
        }

        .stat-icon {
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

        .stat-value {
            font-size: 30px;
            font-weight: 800;
            margin-top: 20px;
            color: #f9fafb;
        }

        .stat-description {
            color: #6b7280;
            font-size: 12px;
            margin-top: 7px;
        }

        /* TABLE */
        .table-panel {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 25px;
            border-bottom: 1px solid #1f2937;
            gap: 15px;
        }

        .table-header h3 {
            margin: 0;
            font-size: 17px;
        }

        .table-header p {
            color: #9ca3af;
            font-size: 13px;
            margin: 7px 0 0;
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: #0f172a;
        }

        th {
            padding: 16px 22px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #9ca3af;
            letter-spacing: .5px;
        }

        td {
            padding: 18px 22px;
            border-top: 1px solid #1f2937;
            font-size: 14px;
        }

        .empty-state {
            padding: 65px 25px;
            text-align: center;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 18px;
            color: #e5e7eb;
            margin: 0;
        }

        .empty-state p {
            font-size: 14px;
            color: #9ca3af;
            margin-top: 10px;
            line-height: 1.7;
        }

        .empty-tag {
            display: inline-block;
            margin-top: 15px;
            font-size: 12px;
            color: #67e8f9;
            background: #12313b;
            padding: 8px 12px;
            border-radius: 8px;
        }

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main-content {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .admin-name {
                display: none;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            GAME<span>ZONE</span>
        </div>

        <div class="nav-label">ADMIN MENU</div>

        <nav class="nav">

            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('admin.players.index') }}" class="nav-link">
                <span class="nav-icon">👥</span>
                Players
            </a>

            <a href="{{ route('admin.games.index') }}" class="nav-link">
                <span class="nav-icon">🎮</span>
                Games
            </a>

            <a href="{{ route('admin.leaderboard') }}" class="nav-link active">
                <span class="nav-icon">🏆</span>
                Leaderboard
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    ↪ &nbsp; Log Out
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h1>Leaderboard</h1>
                <p>Monitor the rankings and scores of your players.</p>
            </div>

            <div class="admin-info">
                <div class="avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="admin-name">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="admin-role">
                        Administrator
                    </div>
                </div>
            </div>

        </header>

        <!-- PAGE HEADING -->
        <section class="page-heading">

            <div>
                <h2>Player Rankings</h2>
                <p>Leaderboard overview and player performance.</p>
            </div>

            <div class="ranking-badge">
                🏆 Ranking System
            </div>

        </section>

        <!-- STATS -->
        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-label">Ranked Players</div>
                    <div class="stat-icon purple">👥</div>
                </div>

                <div class="stat-value">0</div>

                <div class="stat-description">
                    Players with recorded scores
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-label">Highest Score</div>
                    <div class="stat-icon blue">🏆</div>
                </div>

                <div class="stat-value">0</div>

                <div class="stat-description">
                    Current highest recorded score
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-label">Games Ranked</div>
                    <div class="stat-icon cyan">🎮</div>
                </div>

                <div class="stat-value">0</div>

                <div class="stat-description">
                    Games with leaderboard records
                </div>

            </div>

        </section>

        <!-- LEADERBOARD TABLE -->
        <section class="table-panel">

            <div class="table-header">
                <div>
                    <h3>Leaderboard Records</h3>
                    <p>Player rankings sorted by highest score.</p>
                </div>
            </div>

            <div class="table-scroll">

                <table>

                    <thead>
                        <tr>
                            <th>RANK</th>
                            <th>PLAYER</th>
                            <th>GAME</th>
                            <th>SCORE</th>
                            <th>DATE</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- EMPTY STATE -->
                        <tr>
                            <td colspan="5">

                                <div class="empty-state">

                                    <div class="empty-icon">🏆</div>

                                    <h3>No leaderboard records yet</h3>

                                    <p>
                                        Player rankings will appear here once the
                                        games start recording scores.
                                    </p>

                                    <div class="empty-tag">
                                        Leaderboard is ready
                                    </div>

                                </div>

                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
