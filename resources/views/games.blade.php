
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Lobby | GameZone</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080d18;
            color: #f8fafc;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            background: #101827;
            border-right: 1px solid #263449;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            font-size: 24px;
            font-weight: 900;
            color: #60a5fa;
            letter-spacing: 2px;
            padding: 10px 12px 30px;
        }

        .logo span {
            color: white;
        }

        .nav-label {
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #94a3b8;
            padding: 13px 14px;
            border-radius: 10px;
            font-size: 14px;
            transition: .2s;
        }

        .nav-links a:hover {
            background: #1e293b;
            color: white;
        }

        .nav-links a.active {
            background: #1d4ed8;
            color: white;
            font-weight: bold;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-bottom a {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            font-size: 13px;
            padding: 12px;
            border-radius: 10px;
        }

        .sidebar-bottom a:hover {
            background: #1e293b;
            color: white;
        }

        /* MAIN */

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .topbar-left h1 {
            font-size: 28px;
            font-weight: 900;
        }

        .topbar-left p {
            margin-top: 7px;
            color: #94a3b8;
            font-size: 13px;
        }

        .player-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #111a2b;
            border: 1px solid #263449;
            padding: 10px 16px;
            border-radius: 12px;
        }

        .player-avatar {
            width: 38px;
            height: 38px;
            background: #1d4ed8;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 17px;
        }

        .player-info h4 {
            font-size: 13px;
            margin-bottom: 4px;
        }

        .player-info p {
            color: #94a3b8;
            font-size: 11px;
        }

        /* HERO */

        .hero {
            background: linear-gradient(120deg, #14264a, #111a2b 60%, #172033);
            border: 1px solid #273449;
            border-radius: 18px;
            padding: 35px;
            margin-bottom: 35px;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "⚔";
            position: absolute;
            right: 50px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 170px;
            opacity: .08;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 650px;
        }

        .hero-tag {
            display: inline-block;
            background: #1d4ed8;
            color: white;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 7px 12px;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .hero h2 {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 12px;
        }

        .hero p {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.8;
            max-width: 500px;
        }

        .hero-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 13px 20px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .hero-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* SECTION */

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 21px;
            font-weight: 800;
        }

        .game-count {
            font-size: 12px;
            color: #94a3b8;
            background: #111a2b;
            border: 1px solid #263449;
            padding: 8px 12px;
            border-radius: 20px;
        }

        /* GAME CARDS */

        .games-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .game-card {
            background: #111a2b;
            border: 1px solid #263449;
            border-radius: 16px;
            overflow: hidden;
            transition: .25s;
            display: flex;
            flex-direction: column;
        }

        .game-card:hover {
            transform: translateY(-5px);
            border-color: #475569;
            box-shadow: 0 15px 30px rgba(0,0,0,.2);
        }

        .game-cover {
            height: 190px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .game-cover .game-emoji {
            font-size: 85px;
            transition: .3s;
        }

        .game-card:hover .game-emoji {
            transform: scale(1.1);
        }

        .bike-cover {
            background: linear-gradient(135deg, #172554, #0f172a);
        }

        .snake-cover {
            background: linear-gradient(135deg, #14532d, #0f172a);
        }

        .arena-cover {
            background: linear-gradient(135deg, #581c87, #0f172a);
        }

        .offroad-cover {
            background: linear-gradient(135deg, #7c2d12, #292524);
        }

        .game-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 7px 10px;
            border-radius: 20px;
            background: rgba(15,23,42,.8);
            border: 1px solid rgba(255,255,255,.1);
            color: #e2e8f0;
            font-size: 10px;
            font-weight: bold;
        }

        .game-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .game-body h3 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .game-body p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.7;
            min-height: 60px;
        }

        .game-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        .meta-tag {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid #334155;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: bold;
        }

        .game-select-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            color: white;
            padding: 13px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
            margin-top: auto;
            transition: .2s;
        }

        .bike-btn {
            background: #2563eb;
        }

        .bike-btn:hover {
            background: #1d4ed8;
        }

        .snake-btn {
            background: #16a34a;
        }

        .snake-btn:hover {
            background: #15803d;
        }

        .arena-btn {
            background: #9333ea;
        }

        .arena-btn:hover {
            background: #7e22ce;
        }

        .offroad-btn {
            background: #f97316;
        }

        .offroad-btn:hover {
            background: #ea580c;
        }

        /* FOOTER */

        .footer {
            margin-top: 40px;
            border-top: 1px solid #263449;
            padding-top: 20px;
            text-align: center;
            color: #64748b;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .games-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                padding: 20px;
            }

            .hero h2 {
                font-size: 26px;
            }
        }

        @media(max-width: 650px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
                border-right: none;
                border-bottom: 1px solid #263449;
            }

            .logo {
                padding: 5px 10px 15px;
            }

            .nav-label {
                display: none;
            }

            .nav-links {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .nav-links a {
                padding: 10px 12px;
                font-size: 12px;
            }

            .sidebar-bottom {
                display: none;
            }

            .main {
                padding: 18px;
            }

            .topbar-left h1 {
                font-size: 23px;
            }

            .hero {
                padding: 25px;
            }

            .hero h2 {
                font-size: 25px;
            }

            .hero::after {
                right: 10px;
                font-size: 100px;
            }

            .games-grid {
                grid-template-columns: 1fr;
            }

            .game-cover {
                height: 180px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            GAME<span>ZONE</span>
        </div>

        <div class="nav-label">PLAYER MENU</div>

        <nav class="nav-links">

            <a href="{{ route('dashboard') }}">
                <span>🏠</span> Lobby
            </a>

            <a href="{{ route('games') }}" class="active">
                <span>🎮</span> Games
            </a>

            <a href="{{ route('leaderboard') }}">
                <span>🏆</span> Leaderboard
            </a>

            <a href="{{ route('profile.edit') }}">
                <span>👤</span> Profile
            </a>

        </nav>

        <div class="sidebar-bottom">

            <a href="{{ route('profile.edit') }}">
                ⚙ Account Settings
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main">

        <header class="topbar">

            <div class="topbar-left">
                <h1>Game Lobby</h1>
                <p>Choose a game and start playing.</p>
            </div>

            <div class="player-info">

                <div class="player-avatar">
                    🎮
                </div>

                <div>
                    <h4>{{ Auth::user()->name }}</h4>
                    <p>PLAYER</p>
                </div>

            </div>

        </header>

        <!-- HERO -->

        <section class="hero">

            <div class="hero-content">

                <span class="hero-tag">GAMEZONE ARCADE</span>

                <h2>Ready to Play?</h2>

                <p>
                    Explore the GameZone collection, challenge yourself,
                    beat your high scores, and prove your skills.
                    Choose your favorite game and jump into the action.
                </p>

                <a href="#available-games" class="hero-btn">
                    EXPLORE GAMES →
                </a>

            </div>

        </section>

        <!-- AVAILABLE GAMES -->

        <section id="available-games">

            <div class="section-header">

                <h2>Available Games</h2>

                <span class="game-count">
                    4 PLAYABLE GAMES
                </span>

            </div>

            <div class="games-grid">

                <!-- TRAFFIC BIKE RACING -->

                <article class="game-card">

                    <div class="game-cover bike-cover">

                        <span class="game-badge">RACING</span>

                        <div class="game-emoji">
                            🏍️
                        </div>

                    </div>

                    <div class="game-body">

                        <h3>Traffic Bike Racing</h3>

                        <p>
                            Ride your motorcycle through busy traffic.
                            Dodge vehicles, survive the road,
                            and achieve the highest score.
                        </p>

                        <div class="game-meta">
                            <span class="meta-tag">🏍️ Racing</span>
                            <span class="meta-tag">⌨ Keyboard</span>
                            <span class="meta-tag">⚡ Action</span>
                        </div>

                        <a href="{{ route('racing.game') }}"
                           class="game-select-btn bike-btn">
                            PLAY GAME →
                        </a>

                    </div>

                </article>

                <!-- SNAKE GAME -->

                <article class="game-card">

                    <div class="game-cover snake-cover">

                        <span class="game-badge">ARCADE</span>

                        <div class="game-emoji">
                            🐍
                        </div>

                    </div>

                    <div class="game-body">

                        <h3>Snake Game</h3>

                        <p>
                            Eat food, grow your snake, avoid obstacles,
                            and keep your snake alive as long as possible.
                        </p>

                        <div class="game-meta">
                            <span class="meta-tag">🐍 Arcade</span>
                            <span class="meta-tag">⌨ Keyboard</span>
                            <span class="meta-tag">🎯 Survival</span>
                        </div>

                        <a href="{{ route('snake.game') }}"
                           class="game-select-btn snake-btn">
                            PLAY GAME →
                        </a>

                    </div>

                </article>

                <!-- BATTLE ARENA -->

                <article class="game-card">

                    <div class="game-cover arena-cover">

                        <span class="game-badge">ACTION</span>

                        <div class="game-emoji">
                            ⚔️
                        </div>

                    </div>

                    <div class="game-body">

                        <h3>Battle Arena</h3>

                        <p>
                            Fight enemies, select your character and weapon,
                            survive the waves, defeat the boss,
                            and become the arena champion.
                        </p>

                        <div class="game-meta">
                            <span class="meta-tag">⚔️ Action</span>
                            <span class="meta-tag">🔫 Shooting</span>
                            <span class="meta-tag">👾 Survival</span>
                        </div>

                        <a href="{{ route('action.game') }}"
                           class="game-select-btn arena-btn">
                            PLAY GAME →
                        </a>

                    </div>

                </article>

                <!-- OFFROAD MADNESS -->

                <article class="game-card">

                    <div class="game-cover offroad-cover">

                        <span class="game-badge">OFFROAD</span>

                        <div class="game-emoji">
                            🏜️
                        </div>

                    </div>

                    <div class="game-body">

                        <h3>Offroad Madness</h3>

                        <p>
                            Drive powerful offroad vehicles, equip weapons,
                            use nitro, destroy enemies, and survive
                            dangerous terrain.
                        </p>

                        <div class="game-meta">
                            <span class="meta-tag">🏜️ Offroad</span>
                            <span class="meta-tag">🔫 Combat</span>
                            <span class="meta-tag">🚙 Vehicles</span>
                        </div>

                        <a href="{{ route('offroad.game') }}"
                           class="game-select-btn offroad-btn">
                            PLAY GAME →
                        </a>

                    </div>

                </article>

            </div>

        </section>

        <footer class="footer">
            © {{ date('Y') }} GameZone — Play, Compete, Win.
        </footer>

    </main>

</div>

</body>
</html>
