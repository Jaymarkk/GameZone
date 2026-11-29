
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameZone - Leaderboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lobby-body">

<div class="lobby-wrapper">

    <!-- SIDEBAR -->
    <aside class="lobby-sidebar">
        <div class="lobby-brand">
            <x-application-logo />
        </div>

        <nav class="lobby-nav">
            <a href="{{ route('dashboard') }}" class="lobby-nav-link">
                <span>⌂</span> Lobby
            </a>

            <a href="{{ route('games') }}" class="lobby-nav-link">
                <span>🎮</span> Games
            </a>

            <a href="{{ route('leaderboard') }}" class="lobby-nav-link active">
                <span>🏆</span> Leaderboard
            </a>

           <a href="{{ route('profile.edit') }}"
   class="lobby-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
    <span>👤</span> My Profile
     </a>

        <div class="lobby-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="lobby-logout">
                    ↪ Log Out
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="lobby-main">

        <header class="lobby-header">
            <div>
                <p class="lobby-eyebrow">GAMEZONE PLATFORM</p>
                <h1>Leaderboard</h1>
            </div>

            <div class="lobby-user">
                <div class="lobby-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="lobby-user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Player</span>
                </div>
            </div>
        </header>

        <!-- INTRO -->
        <section class="leaderboard-intro">
            <div>
                <span class="leaderboard-tag">🏆 HALL OF FAME</span>
                <h2>Top <span>Players</span></h2>
                <p>See who's leading the GameZone and chase the top spot.</p>
            </div>
        </section>

        <!-- TOP THREE -->
        <section class="leaderboard-top-three">

            <!-- 2ND PLACE -->
            <div class="leaderboard-podium second-place">
                <div class="podium-avatar">🥈</div>
                <span class="podium-rank">#2 PLAYER</span>
                <h3>Shadow</h3>
                <p>8,450 XP</p>
                <div class="podium-base base-second">2</div>
            </div>

            <!-- 1ST PLACE -->
            <div class="leaderboard-podium first-place">
                <div class="podium-avatar">👑</div>
                <span class="podium-rank">#1 CHAMPION</span>
                <h3>Champion</h3>
                <p>12,800 XP</p>
                <div class="podium-base base-first">1</div>
            </div>

            <!-- 3RD PLACE -->
            <div class="leaderboard-podium third-place">
                <div class="podium-avatar">🥉</div>
                <span class="podium-rank">#3 PLAYER</span>
                <h3>Phantom</h3>
                <p>6,920 XP</p>
                <div class="podium-base base-third">3</div>
            </div>

        </section>

        <!-- RANKINGS TABLE -->
        <section class="leaderboard-table-section">

            <div class="leaderboard-table-heading">
                <div>
                    <p class="lobby-eyebrow">PLAYER RANKINGS</p>
                    <h2>All Players</h2>
                </div>

                <span class="leaderboard-season">SEASON 01</span>
            </div>

            <div class="leaderboard-table-wrapper">
                <table class="leaderboard-table">
                    <thead>
                        <tr>
                            <th>RANK</th>
                            <th>PLAYER</th>
                            <th>SCORE</th>
                            <th>GAMES</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr class="rank-gold">
                            <td><span class="rank-number">01</span></td>
                            <td>
                                <div class="rank-player">
                                    <div class="rank-avatar">👑</div>
                                    <div>
                                        <strong>Champion</strong>
                                        <small>Elite Player</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong class="rank-score">12,800</strong></td>
                            <td>42</td>
                            <td><span class="rank-status gold-status">TOP 1</span></td>
                        </tr>

                        <tr>
                            <td><span class="rank-number">02</span></td>
                            <td>
                                <div class="rank-player">
                                    <div class="rank-avatar">🎮</div>
                                    <div>
                                        <strong>Shadow</strong>
                                        <small>Pro Player</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong class="rank-score">8,450</strong></td>
                            <td>36</td>
                            <td><span class="rank-status">TOP 2</span></td>
                        </tr>

                        <tr>
                            <td><span class="rank-number">03</span></td>
                            <td>
                                <div class="rank-player">
                                    <div class="rank-avatar">⚡</div>
                                    <div>
                                        <strong>Phantom</strong>
                                        <small>Pro Player</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong class="rank-score">6,920</strong></td>
                            <td>30</td>
                            <td><span class="rank-status">TOP 3</span></td>
                        </tr>

                        <tr>
                            <td><span class="rank-number">04</span></td>
                            <td>
                                <div class="rank-player">
                                    <div class="rank-avatar">🚀</div>
                                    <div>
                                        <strong>Nova</strong>
                                        <small>Player</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong class="rank-score">5,780</strong></td>
                            <td>25</td>
                            <td><span class="rank-status">PLAYER</span></td>
                        </tr>

                        <tr>
                            <td><span class="rank-number">05</span></td>
                            <td>
                                <div class="rank-player">
                                    <div class="rank-avatar">🔥</div>
                                    <div>
                                        <strong>Blaze</strong>
                                        <small>Player</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong class="rank-score">4,320</strong></td>
                            <td>21</td>
                            <td><span class="rank-status">PLAYER</span></td>
                        </tr>

                        <tr>
                            <td><span class="rank-number">06</span></td>
                            <td>
                                <div class="rank-player">
                                    <div class="rank-avatar">🌙</div>
                                    <div>
                                        <strong>Lunar</strong>
                                        <small>Player</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong class="rank-score">3,950</strong></td>
                            <td>18</td>
                            <td><span class="rank-status">PLAYER</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p class="leaderboard-note">
                Scores displayed are sample rankings. Actual game scores will be connected later.
            </p>

        </section>

        <footer class="lobby-footer">
            GAMEZONE <span>•</span> PLAY <span>•</span> COMPETE <span>•</span> WIN
        </footer>

    </main>
</div>

</body>
</html>
