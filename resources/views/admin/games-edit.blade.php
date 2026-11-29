
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game - GameZone</title>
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

        .page-wrapper {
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

        /* FORM */
        .form-container {
            max-width: 900px;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h2 {
            font-size: 22px;
            margin: 0;
        }

        .form-heading p {
            font-size: 14px;
            color: #9ca3af;
            margin-top: 8px;
        }

        .form-card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 16px;
            padding: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 10px;
        }

        .form-group label span {
            color: #f87171;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            background: #0b0f19;
            color: #f9fafb;
            border: 1px solid #374151;
            border-radius: 10px;
            padding: 13px 15px;
            outline: none;
            font-size: 14px;
            transition: .2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, .15);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 140px;
        }

        .form-group input[type="file"] {
            padding: 12px;
        }

        .hint {
            font-size: 12px;
            color: #6b7280;
            margin-top: 8px;
        }

        .error-message {
            color: #f87171;
            font-size: 13px;
            margin-top: 8px;
        }

        .alert-error {
            background: #3b1e28;
            color: #fca5a5;
            border: 1px solid #7f1d1d;
            border-radius: 10px;
            padding: 15px 18px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .current-image {
            margin-top: 10px;
        }

        .current-image img {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #374151;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #1f2937;
        }

        .btn {
            text-decoration: none;
            border: none;
            border-radius: 10px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-cancel {
            background: #1f2937;
            color: #d1d5db;
        }

        .btn-cancel:hover {
            background: #374151;
        }

        .btn-save {
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: white;
        }

        .btn-save:hover {
            opacity: .85;
            transform: translateY(-1px);
        }

        @media (max-width: 900px) {
            .page-wrapper {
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
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .form-card {
                padding: 20px;
            }

            .admin-name {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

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

    <!-- MAIN -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h1>Edit Game</h1>
                <p>Update the details of your game.</p>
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

        <!-- FORM -->
        <div class="form-container">

            <div class="form-heading">
                <h2>Edit Game Information</h2>
                <p>Modify the information of {{ $game->title }}.</p>
            </div>

            <div class="form-card">

                @if ($errors->any())
                    <div class="alert-error">
                        <strong>Please fix the following errors:</strong>
                        <ul style="margin: 10px 0 0 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.games.update', $game) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        <!-- TITLE -->
                        <div class="form-group">
                            <label for="title">Game Title <span>*</span></label>

                            <input type="text"
                                   id="title"
                                   name="title"
                                   value="{{ old('title', $game->title) }}"
                                   required>

                            @error('title')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- CATEGORY -->
                        <div class="form-group">
                            <label for="category">Category <span>*</span></label>

                            <input type="text"
                                   id="category"
                                   name="category"
                                   value="{{ old('category', $game->category) }}"
                                   required>

                            @error('category')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="form-group full-width">
                            <label for="description">Game Description <span>*</span></label>

                            <textarea id="description"
                                      name="description"
                                      required>{{ old('description', $game->description) }}</textarea>

                            @error('description')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- CURRENT IMAGE -->
                        <div class="form-group full-width">

                            <label>Current Game Image</label>

                            @if($game->image)
                                <div class="current-image">
                                    <img src="{{ asset('storage/' . $game->image) }}"
                                         alt="{{ $game->title }}">
                                </div>
                            @else
                                <div class="hint">
                                    No image uploaded for this game.
                                </div>
                            @endif

                        </div>

                        <!-- NEW IMAGE -->
                        <div class="form-group full-width">
                            <label for="image">Replace Game Image</label>

                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept="image/png,image/jpeg,image/jpg,image/webp">

                            <div class="hint">
                                Optional. Leave blank to keep the current image.
                                PNG, JPG, JPEG or WEBP. Maximum 2MB.
                            </div>

                            @error('image')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- GAME URL -->
                        <div class="form-group full-width">
                            <label for="game_url">Game URL</label>

                            <input type="text"
                                   id="game_url"
                                   name="game_url"
                                   value="{{ old('game_url', $game->game_url) }}"
                                   placeholder="Enter game link or path">

                            @error('game_url')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- STATUS -->
                        <div class="form-group">
                            <label for="status">Game Status <span>*</span></label>

                            <select id="status" name="status" required>

                                <option value="active"
                                    {{ old('status', $game->status) == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="inactive"
                                    {{ old('status', $game->status) == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- ACTIONS -->
                    <div class="form-actions">

                        <a href="{{ route('admin.games.index') }}"
                           class="btn btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-save">
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

</body>
</html>
