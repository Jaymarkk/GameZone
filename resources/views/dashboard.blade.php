<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameZone | Player Lobby</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0b1120;
            color: #f8fafc;
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #111827;
            border-right: 1px solid #263247;
            padding: 28px 20px;
        }

        .logo {
            font-size: 26px;
            font-weight: 900;
            color: #60a5fa;
            margin-bottom: 40px;
        }

        .logo span {
            color: white;
        }

        .nav-label {
            font-size: 11px;
            color: #64748b;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #94a3b8;
            padding: 13px 15px;
            border-radius: 10px;
            transition: 0.2s;
            font-size: 14px;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #1e3a8a;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 20px;
        }

        .topbar h2 {
            font-size: 25px;
        }

        .topbar p {
            color: #94a3b8;
            margin-top: 7px;
            font-size: 14px;
        }

        .user-box {
            background: #172033;
            padding: 12px 18px;
            border: 1px solid #273449;
            border-radius: 12px;
            color: #cbd5e1;
            font-size: 14px;
        }

        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #1e3a8a, #312e81, #111827);
            padding: 40px;
            border-radius: 22px;
            border: 1px solid #334155;
            margin-bottom: 40px;
        }

        .hero::after {
            content: "🎮";
            position: absolute;
            right: 50px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 120px;
            opacity: 0.15;
        }

        .hero small {
            color: #93c5fd;
            letter-spacing: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .hero h1 {
            font-size: 35px;
            margin-top: 12px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #cbd5e1;
            max-width: 500px;
            line-height: 1.7;
            font-size: 14px;
        }

        .hero-button {
            display: inline-block;
            margin-top: 22px;
            background: white;
            color: #1e3a8a;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .hero-button:hover {
            transform: translateY(-2px);
            background: #dbeafe;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .section-header h2 {
            font-size: 22px;
        }

        .section-header span {
            color: #64748b;
            font-size: 12px;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .game-card {
            background: #151e30;
            border: 1px solid #263449;
            border-radius: 18px;
            overflow: hidden;
            transition: 0.3s;
        }

        .game-card:hover {
            transform: translateY(-6px);
            border-color: #3b82f6;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.10);
        }

        .game-cover {
            height: 190px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            font-size: 75px;
        }

        .arcade-cover {
            background: linear-gradient(135deg, #065f46, #0f172a);
        }

        .racing-cover {
            background: linear-gradient(135deg, #7c2d12, #0f172a);
        }

        .action-cover {
            background: linear-gradient(135deg, #7f1d1d, #312e81);
        }

        .game-tag {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(15, 23, 42, 0.8);
            color: #cbd5e1;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .game-info {
            padding: 22px;
        }

        .game-info h3 {
            font-size: 19px;
            margin-bottom: 10px;
        }

        .game-info p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.7;
            min-height: 45px;
        }

        .play-button {
            display: block;
            width: 100%;
            text-align: center;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-top: 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .play-button:hover {
            background: #1d4ed8;
        }

        .footer {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #263449;
            color: #64748b;
            font-size: 12px;
            text-align: center;
        }

        @media(max-width: 1100px) {
            .games-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 25px;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .logo {
                margin-bottom: 20px;
            }

            .nav-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .games-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 28px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .hero::after {
                right: 15px;
                font-size: 75px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">GAME<span>ZONE</span></div>

        <div class="nav-label">PLAYER MENU</div>

        <nav class="nav-menu">
            <a href="{{ route('dashboard') }}" class="active">🏠 Lobby</a>
            <a href="{{ route('games') }}">🎮 Games</a>
            <a href="{{ route('leaderboard') }}">🏆 Leaderboard</a>
            <a href="{{ route('profile.edit') }}">👤 Profile</a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h2>Player Lobby</h2>
                <p>Welcome back, {{ Auth::user()->name }}! Ready to play?</p>
            </div>

            <div class="user-box">
                👤 {{ Auth::user()->name }}
            </div>
        </div>

        <!-- HERO -->
        <section class="hero">
            <small>GAMEZONE • PLAY • COMPETE</small>

            <h1>Ready to Play?</h1>

            <p>
                Explore your games, challenge yourself, and enjoy
                the gaming experience. Choose your game and start playing.
            </p>

            <a href="{{ route('games') }}" class="hero-button">
                EXPLORE GAMES →
            </a>
        </section>

        <!-- FEATURED GAMES -->
        <section>

            <div class="section-header">
                <h2>Featured Games</h2>
                <span>3 AVAILABLE GAMES</span>
            </div>

            <div class="games-grid">

                <!-- SNAKE -->
                <div class="game-card">
                    <div class="game-cover arcade-cover">
                        <span class="game-tag">ARCADE</span>
                        🐍
                    </div>

                    <div class="game-info">
                        <h3>Snake Game</h3>

                        <p>
                            Grow your snake, collect food, and beat
                            your highest score in this classic arcade game.
                        </p>

                        <a href="{{ route('snake.game') }}" class="play-button">
                            PLAY NOW →
                        </a>
                    </div>
                </div>

                <!-- RACING -->
                <div class="game-card">
                    <div class="game-cover racing-cover">
                        <span class="game-tag">RACING</span>
                        🏎️
                    </div>

                    <div class="game-info">
                        <h3>Traffic Bike Racing</h3>

                        <p>
                            Dodge traffic, survive the highway, and see
                            how far you can ride.
                        </p>

                        <a href="{{ route('racing.game') }}" class="play-button">
                            PLAY NOW →
                        </a>
                    </div>
                </div>

                <!-- ACTION -->
                <div class="game-card">
                    <div class="game-cover action-cover">
                        <span class="game-tag">ACTION</span>
                        ⚔️
                    </div>

                    <div class="game-info">
                        <h3>Battle Arena</h3>

                        <p>
                            Fight enemies, upgrade your abilities,
                            choose your loadout, and survive the arena.
                        </p>

                        <a href="{{ route('action.game') }}" class="play-button">
                            PLAY NOW →
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} GameZone. All rights reserved.
        </footer>

    </main>

</body>
</html>