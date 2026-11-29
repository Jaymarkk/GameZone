
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Players Management - GameZone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background: #0b0f19;
            color: #e5e7eb;
        }

        /* MAIN WRAPPER */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR - SAME AS DASHBOARD */
        .admin-sidebar {
            width: 250px;
            min-width: 250px;
            max-width: 250px;
            flex: 0 0 250px;

            background: #111827;
            border-right: 1px solid #1f2937;
            padding: 25px 18px;

            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* BRAND - SAME AS DASHBOARD */
        .admin-brand {
            font-size: 25px;
            font-weight: 800;
            color: #a78bfa;
            padding: 10px 12px 30px;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .admin-brand span {
            color: #22d3ee;
        }

        /* MENU LABEL */
        .admin-nav-label {
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        /* NAVIGATION - SAME AS DASHBOARD */
        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 13px;

            width: 100%;
            padding: 13px 15px;

            text-decoration: none;
            color: #9ca3af;
            font-size: 14px;

            border-radius: 10px;
            border: 1px solid transparent;
            transition: .2s;
            white-space: nowrap;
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
            flex-shrink: 0;
        }

        /* LOGOUT - SAME AS DASHBOARD */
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

        .admin-logout:hover {
            background: #3b1e28;
        }

        /* MAIN CONTENT */
        .admin-main {
            flex: 1;
            min-width: 0;
            padding: 30px 35px;
        }

        /* TOP BAR */
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;

            border-bottom: 1px solid #1f2937;
            padding-bottom: 22px;
            margin-bottom: 30px;

            gap: 20px;
            flex-wrap: wrap;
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

        /* ADMIN BADGE */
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
            flex-shrink: 0;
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

        /* TOTAL PLAYERS CARD */
        .stats-card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 28px;
            width: 260px;
        }

        .stats-card p {
            color: #9ca3af;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stats-card h2 {
            color: #22d3ee;
            font-size: 30px;
            font-weight: 800;
        }

        /* TABLE PANEL */
        .panel {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            padding: 24px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .panel-header h2 {
            font-size: 17px;
            font-weight: 700;
            color: #f3f4f6;
        }

        /* SEARCH */
        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-form input {
            background: #0b0f19;
            border: 1px solid #334155;
            color: white;
            padding: 11px 14px;
            border-radius: 9px;
            outline: none;
            width: 250px;
        }

        .search-form input:focus {
            border-color: #8b5cf6;
        }

        .search-btn {
            background: #7c3aed;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 9px;
            cursor: pointer;
            transition: .2s;
        }

        .search-btn:hover {
            background: #6d28d9;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            padding: 15px 12px;
            border-bottom: 1px solid #1f2937;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #253247;
            color: #f3f4f6;
        }

        .player-name {
            color: #f1f5f9;
            font-weight: 600;
        }

        .player-email {
            color: #9ca3af;
            font-size: 13px;
            margin-top: 5px;
        }

        /* ROLE */
        .role-badge {
            background: #172e49;
            color: #22d3ee;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        /* DELETE */
        .delete-btn {
            background: #7f1d1d;
            border: 1px solid #991b1b;
            color: #fca5a5;
            padding: 8px 13px;
            border-radius: 8px;
            cursor: pointer;
            transition: .2s;
        }

        .delete-btn:hover {
            background: #991b1b;
        }

        /* SUCCESS MESSAGE */
        .success-message {
            background: #064e3b;
            border: 1px solid #047857;
            color: #a7f3d0;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* EMPTY */
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        /* PAGINATION */
        .pagination-wrapper {
            margin-top: 25px;
        }

        .pagination-wrapper nav p {
            color: #9ca3af;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .admin-main {
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
                min-width: 100%;
                max-width: 100%;
                flex: 0 0 auto;
                min-height: auto;
                padding: 15px;
            }

            .admin-brand {
                padding: 10px 10px 20px;
            }

            .admin-nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-sidebar-bottom {
                padding-top: 15px;
            }

            .admin-main {
                padding: 20px;
            }

            .admin-topbar {
                align-items: flex-start;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
                min-width: 0;
            }

            .stats-card {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .admin-topbar h1 {
                font-size: 20px;
            }

            .admin-user-name {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR - MATCH DASHBOARD -->
    <aside class="admin-sidebar">

        <div class="admin-brand">
            GAME<span>ZONE</span>
        </div>

        <div class="admin-nav-label">
            ADMIN MENU
        </div>

        <nav class="admin-nav">

            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('admin.players.index') }}" class="admin-nav-link active">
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
                <h1>Players Management</h1>
                <p>Manage registered GameZone player accounts.</p>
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

        <!-- TOTAL PLAYERS -->
        <section class="stats-card">
            <p>Total Registered Players</p>
            <h2>{{ number_format($totalPlayers) }}</h2>
        </section>

        <!-- PLAYER TABLE -->
        <section class="panel">

            <div class="panel-header">

                <h2>Player Accounts</h2>

                <!-- SEARCH -->
                <form method="GET"
                      action="{{ route('admin.players.index') }}"
                      class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Search name or email..."
                        value="{{ $search }}">

                    <button type="submit" class="search-btn">
                        Search
                    </button>

                </form>

            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <!-- TABLE -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Player</th>
                            <th>Role</th>
                            <th>Registered</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($players as $player)

                            <tr>

                                <!-- PLAYER -->
                                <td>
                                    <div class="player-name">
                                        {{ $player->name }}
                                    </div>

                                    <div class="player-email">
                                        {{ $player->email }}
                                    </div>
                                </td>

                                <!-- ROLE -->
                                <td>
                                    <span class="role-badge">
                                        {{ ucfirst($player->role) }}
                                    </span>
                                </td>

                                <!-- REGISTERED -->
                                <td>
                                    {{ $player->created_at?->format('M d, Y') }}
                                </td>

                                <!-- ACTION -->
                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.players.destroy', $player->id) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this player?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>

                                    </form>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="empty-message">
                                    No players found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">
                {{ $players->links() }}
            </div>

        </section>

    </main>

</div>

</body>
</html>
7