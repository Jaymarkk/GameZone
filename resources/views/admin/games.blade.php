
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games Management - GameZone</title>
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

        /* CONTENT */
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

        .btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-add:hover {
            opacity: .85;
            transform: translateY(-1px);
        }

        /* STAT */
        .stat-card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .stat-label {
            color: #9ca3af;
            font-size: 13px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 800;
            color: #f9fafb;
            margin-top: 15px;
        }

        /* TABLE PANEL */
        .table-panel {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 15px;
            overflow: hidden;
        }

        .table-header {
            padding: 22px 25px;
            border-bottom: 1px solid #1f2937;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .table-header h3 {
            font-size: 17px;
            margin: 0;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-input {
            background: #0b0f19;
            color: #f9fafb;
            border: 1px solid #374151;
            border-radius: 9px;
            padding: 11px 14px;
            outline: none;
            width: 250px;
        }

        .search-input:focus {
            border-color: #8b5cf6;
        }

        .search-btn {
            border: none;
            background: #27213e;
            color: #c4b5fd;
            padding: 11px 15px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
        }

        .search-btn:hover {
            background: #382c5c;
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #0f172a;
        }

        th {
            text-align: left;
            padding: 16px 20px;
            font-size: 12px;
            letter-spacing: .5px;
            color: #9ca3af;
            font-weight: 700;
        }

        td {
            padding: 17px 20px;
            border-top: 1px solid #1f2937;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: rgba(255,255,255,.02);
        }

        .game-image {
            width: 65px;
            height: 55px;
            border-radius: 10px;
            object-fit: cover;
            background: #1f2937;
            border: 1px solid #374151;
        }

        .game-placeholder {
            width: 65px;
            height: 55px;
            border-radius: 10px;
            background: #1f2937;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .game-title {
            font-weight: 600;
            color: #f9fafb;
        }

        .game-description {
            color: #6b7280;
            font-size: 12px;
            margin-top: 5px;
            max-width: 250px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .category-badge {
            display: inline-block;
            padding: 7px 11px;
            background: #172e51;
            color: #93c5fd;
            border-radius: 8px;
            font-size: 12px;
        }

        .status-active {
            display: inline-block;
            padding: 7px 11px;
            background: #123b2b;
            color: #86efac;
            border-radius: 8px;
            font-size: 12px;
        }

        .status-inactive {
            display: inline-block;
            padding: 7px 11px;
            background: #3b1e28;
            color: #fca5a5;
            border-radius: 8px;
            font-size: 12px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: #172e51;
            color: #93c5fd;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #1e40af;
            transition: .2s;
        }

        .btn-edit:hover {
            background: #1e40af;
            color: white;
        }

        .btn-delete {
            background: #3b1e28;
            color: #fca5a5;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #7f1d1d;
            cursor: pointer;
            transition: .2s;
        }

        .btn-delete:hover {
            background: #7f1d1d;
            color: white;
        }

        .alert-success {
            background: #123b2b;
            border: 1px solid #166534;
            color: #86efac;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state .icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 18px;
            margin: 0;
        }

        .empty-state p {
            color: #9ca3af;
            font-size: 14px;
            margin-top: 10px;
        }

        /* PAGINATION */
        .pagination-wrapper {
            padding: 20px 25px;
            border-top: 1px solid #1f2937;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            color: #c4b5fd;
        }

        @media (max-width: 900px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main-content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-form {
                width: 100%;
            }

            .search-input {
                width: 100%;
            }

            .admin-name {
                display: none;
            }

            .table-header {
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

            <a href="{{ route('admin.games.index') }}" class="nav-link active">
                <span class="nav-icon">🎮</span>
                Games
            </a>

            <a href="{{ route('admin.leaderboard') }}" class="nav-link">
                <span class="nav-icon">🏆</span>
                Leaderboard
            </a>

        </nav>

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
                <h1>Games Management</h1>
                <p>Manage your GameZone game library.</p>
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
                <h2>Game Library</h2>
                <p>Add, edit, and delete games on your platform.</p>
            </div>

            <a href="{{ route('admin.games.create') }}" class="btn-add">
                + Add Game
            </a>

        </section>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- TOTAL GAMES -->
        <div class="stat-card">

            <div class="stat-label">
                Total Games
            </div>

            <div class="stat-value">
                {{ $totalGames }}
            </div>

        </div>

        <!-- TABLE -->
        <section class="table-panel">

            <div class="table-header">

                <h3>Games List</h3>

                <form action="{{ route('admin.games.index') }}" method="GET" class="search-form">

                    <input type="text"
                           name="search"
                           class="search-input"
                           placeholder="Search title or category..."
                           value="{{ $search }}">

                    <button type="submit" class="search-btn">
                        Search
                    </button>

                </form>

            </div>

            <div class="table-scroll">

                <table>

                    <thead>
                        <tr>
                            <th>IMAGE</th>
                            <th>GAME</th>
                            <th>CATEGORY</th>
                            <th>STATUS</th>
                            <th>DATE ADDED</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($games as $game)

                            <tr>

                                <!-- IMAGE -->
                                <td>
                                    @if($game->image)
                                        <img src="{{ asset('storage/' . $game->image) }}"
                                             alt="{{ $game->title }}"
                                             class="game-image">
                                    @else
                                        <div class="game-placeholder">
                                            🎮
                                        </div>
                                    @endif
                                </td>

                                <!-- TITLE -->
                                <td>
                                    <div class="game-title">
                                        {{ $game->title }}
                                    </div>

                                    <div class="game-description">
                                        {{ $game->description }}
                                    </div>
                                </td>

                                <!-- CATEGORY -->
                                <td>
                                    <span class="category-badge">
                                        {{ $game->category }}
                                    </span>
                                </td>

                                <!-- STATUS -->
                                <td>
                                    @if($game->status === 'active')
                                        <span class="status-active">
                                            Active
                                        </span>
                                    @else
                                        <span class="status-inactive">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <!-- DATE -->
                                <td>
                                    {{ $game->created_at->format('M d, Y') }}
                                </td>

                                <!-- ACTIONS -->
                                <td>
                                    <div class="actions">

                                        <!-- EDIT -->
                                        <a href="{{ route('admin.games.edit', $game) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <!-- DELETE -->
                                        <form action="{{ route('admin.games.destroy', $game) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this game?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">

                                    <div class="empty-state">

                                        <div class="icon">🎮</div>

                                        <h3>No games found</h3>

                                        <p>
                                            Add your first game to start building
                                            your GameZone library.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">
                {{ $games->links() }}
            </div>

        </section>

    </main>

</div>

</body>
</html>
