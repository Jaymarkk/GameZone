<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battle Arena | GameZone</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080d18;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            padding: 25px;
        }

        button {
            font-family: inherit;
        }

        .wrapper {
            width: 100%;
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .header h1 {
            color: #60a5fa;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .back-btn {
            color: #cbd5e1;
            text-decoration: none;
            background: #172033;
            border: 1px solid #273449;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #273449;
        }

        /* LOADOUT SCREEN */

        .loadout-screen {
            background: #101827;
            border: 1px solid #273449;
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .loadout-title {
            margin-bottom: 20px;
        }

        .loadout-title h2 {
            font-size: 25px;
            color: #f8fafc;
            margin-bottom: 8px;
        }

        .loadout-title p {
            font-size: 13px;
            color: #94a3b8;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            color: #cbd5e1;
            margin: 20px 0 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .selection-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .select-card {
            background: #172033;
            border: 2px solid #273449;
            border-radius: 15px;
            padding: 18px;
            cursor: pointer;
            transition: .2s;
            position: relative;
            overflow: hidden;
        }

        .select-card:hover {
            transform: translateY(-4px);
            border-color: #64748b;
        }

        .select-card.selected {
            border-color: #3b82f6;
            background: #1d2d47;
            box-shadow: 0 0 20px rgba(59,130,246,.15);
        }

        .select-card.selected.weapon-card {
            border-color: #a78bfa;
            background: #292341;
            box-shadow: 0 0 20px rgba(167,139,250,.15);
        }

        .character-avatar {
            height: 115px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 72px;
            margin-bottom: 10px;
            border-radius: 12px;
            background: linear-gradient(135deg, #1e293b, #0f172a);
        }

        .weapon-avatar {
            height: 90px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 55px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #292341, #151326);
            border-radius: 12px;
        }

        .select-card h3 {
            font-size: 16px;
            margin-bottom: 6px;
            color: #f8fafc;
        }

        .select-card p {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.5;
            min-height: 35px;
        }

        .stats-mini {
            margin-top: 12px;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .mini-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #cbd5e1;
        }

        .mini-track {
            width: 100%;
            height: 5px;
            background: #334155;
            border-radius: 10px;
            overflow: hidden;
        }

        .mini-fill {
            height: 100%;
            border-radius: 10px;
        }

        .selected-label {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #2563eb;
            color: white;
            padding: 5px 8px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
            display: none;
        }

        .weapon-card.selected .selected-label {
            background: #7c3aed;
        }

        .select-card.selected .selected-label {
            display: block;
        }

        .loadout-summary {
            margin-top: 20px;
            background: #0b1220;
            border: 1px solid #273449;
            border-radius: 12px;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .summary-text {
            font-size: 13px;
            line-height: 1.8;
            color: #94a3b8;
        }

        .summary-text strong {
            color: white;
        }

        .start-battle-btn {
            background: #2563eb;
            border: none;
            color: white;
            padding: 15px 30px;
            font-weight: 900;
            font-size: 14px;
            border-radius: 10px;
            cursor: pointer;
            transition: .2s;
        }

        .start-battle-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* GAME */

        .game-area {
            display: none;
        }

        .game-area.active {
            display: block;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 15px;
        }

        .stat-card {
            background: #111a2b;
            border: 1px solid #263449;
            padding: 15px;
            border-radius: 12px;
        }

        .stat-card small {
            color: #94a3b8;
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 7px;
            letter-spacing: 1px;
        }

        .stat-card h2 {
            font-size: 23px;
            color: #f8fafc;
        }

        .health-container {
            background: #111a2b;
            border: 1px solid #263449;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .health-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .health-track {
            width: 100%;
            height: 12px;
            background: #263449;
            border-radius: 20px;
            overflow: hidden;
        }

        #healthBar {
            height: 100%;
            width: 100%;
            background: #22c55e;
            transition: width .2s;
        }

        .boss-container {
            display: none;
            background: #111a2b;
            border: 1px solid #7f1d1d;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .boss-container.active {
            display: block;
        }

        .boss-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #fca5a5;
        }

        .boss-track {
            height: 12px;
            background: #263449;
            border-radius: 20px;
            overflow: hidden;
        }

        #bossBar {
            height: 100%;
            width: 100%;
            background: #ef4444;
            transition: width .2s;
        }

        .canvas-container {
            position: relative;
            width: 100%;
            border: 2px solid #263449;
            border-radius: 15px;
            overflow: hidden;
            background: #0b1220;
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
        }

        canvas {
            display: block;
            width: 100%;
            height: auto;
            cursor: crosshair;
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(5, 10, 20, .88);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 5;
        }

        .overlay.hidden {
            display: none;
        }

        .overlay-box {
            text-align: center;
            max-width: 450px;
            width: 100%;
        }

        .overlay-box h2 {
            font-size: 38px;
            font-weight: 900;
            color: #60a5fa;
            margin-bottom: 12px;
        }

        .overlay-box p {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .main-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
            transition: .2s;
        }

        .main-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .controls-info {
            margin-top: 15px;
            background: #111a2b;
            border: 1px solid #263449;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }

        .control-item {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.8;
        }

        .control-item strong {
            color: white;
        }

        /* UPGRADE */

        .upgrade-overlay {
            position: absolute;
            inset: 0;
            z-index: 10;
            display: none;
            justify-content: center;
            align-items: center;
            background: rgba(5, 10, 20, .93);
            padding: 20px;
        }

        .upgrade-overlay.active {
            display: flex;
        }

        .upgrade-box {
            width: 100%;
            max-width: 650px;
            text-align: center;
        }

        .upgrade-box h2 {
            font-size: 32px;
            color: #a78bfa;
            margin-bottom: 10px;
        }

        .upgrade-box p {
            color: #94a3b8;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .upgrade-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .upgrade-card {
            background: #162136;
            border: 1px solid #334155;
            padding: 20px 12px;
            border-radius: 14px;
            cursor: pointer;
            transition: .2s;
        }

        .upgrade-card:hover {
            transform: translateY(-5px);
            border-color: #a78bfa;
            background: #202d47;
        }

        .upgrade-card .emoji {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .upgrade-card h3 {
            font-size: 15px;
            color: white;
            margin-bottom: 8px;
        }

        .upgrade-card span {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.5;
        }

        .toast {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #172033;
            border: 1px solid #334155;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            z-index: 20;
            display: none;
            font-weight: bold;
            font-size: 13px;
            text-align: center;
        }

        .toast.active {
            display: block;
        }

        @media(max-width: 850px) {
            .selection-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .header h1 {
                font-size: 22px;
            }

            .selection-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .loadout-screen {
                padding: 15px;
            }

            .character-avatar {
                height: 85px;
                font-size: 55px;
            }

            .weapon-avatar {
                height: 65px;
                font-size: 40px;
            }

            .select-card {
                padding: 12px;
            }

            .upgrade-list {
                grid-template-columns: 1fr;
                max-height: 65vh;
                overflow-y: auto;
            }

            .upgrade-card {
                padding: 12px;
            }

            .upgrade-card .emoji {
                font-size: 25px;
                margin-bottom: 5px;
            }

            .upgrade-box h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <div class="header">
        <h1>⚔ BATTLE ARENA</h1>
        <a href="{{ route('games') }}" class="back-btn">← BACK TO GAMES</a>
    </div>

    <!-- LOADOUT SCREEN -->

    <div class="loadout-screen" id="loadoutScreen">

        <div class="loadout-title">
            <h2>Choose Your Loadout</h2>
            <p>Select your fighter and weapon before entering the arena.</p>
        </div>

        <div class="section-title">Characters</div>

        <div class="selection-grid" id="characterGrid">

            <div class="select-card selected" data-character="nova">
                <div class="selected-label">SELECTED</div>

                <div class="character-avatar">🧑‍🚀</div>

                <h3>Nova</h3>
                <p>Balanced fighter. A reliable choice for beginners.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Health</span>
                        <span>100</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:60%;background:#22c55e"></div>
                    </div>

                    <div class="mini-row">
                        <span>Speed</span>
                        <span>260</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:60%;background:#60a5fa"></div>
                    </div>

                    <div class="mini-row">
                        <span>Damage Bonus</span>
                        <span>0%</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:30%;background:#f59e0b"></div>
                    </div>
                </div>
            </div>

            <div class="select-card" data-character="shadow">
                <div class="selected-label">SELECTED</div>

                <div class="character-avatar">🥷</div>

                <h3>Shadow</h3>
                <p>Fast assassin. Dodges enemies with superior movement.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Health</span>
                        <span>80</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:48%;background:#22c55e"></div>
                    </div>

                    <div class="mini-row">
                        <span>Speed</span>
                        <span>340</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:85%;background:#60a5fa"></div>
                    </div>

                    <div class="mini-row">
                        <span>Damage Bonus</span>
                        <span>0%</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:30%;background:#f59e0b"></div>
                    </div>
                </div>
            </div>

            <div class="select-card" data-character="titan">
                <div class="selected-label">SELECTED</div>

                <div class="character-avatar">🦾</div>

                <h3>Titan</h3>
                <p>Heavy soldier. Tough enough to withstand more damage.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Health</span>
                        <span>160</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:95%;background:#22c55e"></div>
                    </div>

                    <div class="mini-row">
                        <span>Speed</span>
                        <span>190</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:45%;background:#60a5fa"></div>
                    </div>

                    <div class="mini-row">
                        <span>Damage Bonus</span>
                        <span>0%</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:30%;background:#f59e0b"></div>
                    </div>
                </div>
            </div>

            <div class="select-card" data-character="ranger">
                <div class="selected-label">SELECTED</div>

                <div class="character-avatar">🪖</div>

                <h3>Ranger</h3>
                <p>Combat specialist. Deals bonus damage to enemies.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Health</span>
                        <span>100</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:60%;background:#22c55e"></div>
                    </div>

                    <div class="mini-row">
                        <span>Speed</span>
                        <span>250</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:58%;background:#60a5fa"></div>
                    </div>

                    <div class="mini-row">
                        <span>Damage Bonus</span>
                        <span>+25%</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:65%;background:#f59e0b"></div>
                    </div>
                </div>
            </div>

        </div>

        <div class="section-title">Weapons</div>

        <div class="selection-grid" id="weaponGrid">

            <div class="select-card weapon-card selected" data-weapon="pistol">
                <div class="selected-label">SELECTED</div>

                <div class="weapon-avatar">🔫</div>

                <h3>Pistol</h3>
                <p>Balanced weapon. Single projectile with reliable damage.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Damage</span>
                        <span>25</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:40%;background:#f59e0b"></div>
                    </div>

                    <div class="mini-row">
                        <span>Fire Rate</span>
                        <span>Medium</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:50%;background:#60a5fa"></div>
                    </div>
                </div>
            </div>

            <div class="select-card weapon-card" data-weapon="smg">
                <div class="selected-label">SELECTED</div>

                <div class="weapon-avatar">🔫</div>

                <h3>SMG</h3>
                <p>Rapid-fire weapon. Lower damage but shoots quickly.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Damage</span>
                        <span>12</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:25%;background:#f59e0b"></div>
                    </div>

                    <div class="mini-row">
                        <span>Fire Rate</span>
                        <span>Very Fast</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:95%;background:#60a5fa"></div>
                    </div>
                </div>
            </div>

            <div class="select-card weapon-card" data-weapon="shotgun">
                <div class="selected-label">SELECTED</div>

                <div class="weapon-avatar">💥</div>

                <h3>Shotgun</h3>
                <p>Fires multiple pellets. Powerful at close range.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Damage</span>
                        <span>12 x 5</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:80%;background:#f59e0b"></div>
                    </div>

                    <div class="mini-row">
                        <span>Fire Rate</span>
                        <span>Slow</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:25%;background:#60a5fa"></div>
                    </div>
                </div>
            </div>

            <div class="select-card weapon-card" data-weapon="rifle">
                <div class="selected-label">SELECTED</div>

                <div class="weapon-avatar">🎯</div>

                <h3>Assault Rifle</h3>
                <p>Powerful weapon with fast, accurate projectiles.</p>

                <div class="stats-mini">
                    <div class="mini-row">
                        <span>Damage</span>
                        <span>35</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:75%;background:#f59e0b"></div>
                    </div>

                    <div class="mini-row">
                        <span>Fire Rate</span>
                        <span>Fast</span>
                    </div>
                    <div class="mini-track">
                        <div class="mini-fill" style="width:70%;background:#60a5fa"></div>
                    </div>
                </div>
            </div>

        </div>

        <div class="loadout-summary">

            <div class="summary-text" id="loadoutSummary">
                Selected: <strong>Nova</strong> · <strong>Pistol</strong>
            </div>

            <button class="start-battle-btn" id="startBattleBtn">
                ⚔ ENTER ARENA
            </button>

        </div>

    </div>

    <!-- GAME AREA -->

    <div class="game-area" id="gameArea">

        <div class="stats">
            <div class="stat-card">
                <small>Score</small>
                <h2 id="score">0</h2>
            </div>

            <div class="stat-card">
                <small>Kills</small>
                <h2 id="kills">0</h2>
            </div>

            <div class="stat-card">
                <small>Wave</small>
                <h2 id="wave">1</h2>
            </div>

            <div class="stat-card">
                <small>Survival</small>
                <h2 id="time">0s</h2>
            </div>
        </div>

        <div class="health-container">
            <div class="health-top">
                <span id="playerNameLabel">❤️ NOVA</span>
                <span id="healthText">100 / 100</span>
            </div>

            <div class="health-track">
                <div id="healthBar"></div>
            </div>
        </div>

        <div class="boss-container" id="bossContainer">
            <div class="boss-top">
                <span>☠ ARENA BOSS</span>
                <span id="bossText">1000 / 1000</span>
            </div>

            <div class="boss-track">
                <div id="bossBar"></div>
            </div>
        </div>

        <div class="canvas-container">

            <canvas id="gameCanvas" width="900" height="600"></canvas>

            <div class="toast" id="toast"></div>

            <!-- GAME OVER -->

            <div class="overlay hidden" id="gameOverOverlay">
                <div class="overlay-box">
                    <h2 style="color:#ef4444">GAME OVER</h2>

                    <p id="finalStats"></p>

                    <button class="main-btn" id="restartBtn">
                        PLAY AGAIN
                    </button>

                    <button class="main-btn" id="backLoadoutBtn"
                        style="background:#334155;margin-top:10px">
                        CHANGE LOADOUT
                    </button>
                </div>
            </div>

            <!-- UPGRADES -->

            <div class="upgrade-overlay" id="upgradeOverlay">

                <div class="upgrade-box">
                    <h2>⚡ LEVEL UP!</h2>

                    <p>Choose one upgrade to continue your battle.</p>

                    <div class="upgrade-list" id="upgradeList"></div>
                </div>

            </div>

        </div>

        <div class="controls-info">
            <div class="control-item">
                <strong>Movement</strong><br>
                W A S D / Arrow Keys
            </div>

            <div class="control-item">
                <strong>Aim</strong><br>
                Move your mouse
            </div>

            <div class="control-item">
                <strong>Shoot</strong><br>
                Mouse Click / Space
            </div>

            <div class="control-item">
                <strong>Weapon</strong><br>
                <span id="currentWeaponLabel">Pistol</span>
            </div>
        </div>

    </div>

</div>

<script>
const canvas = document.getElementById('gameCanvas');
const ctx = canvas.getContext('2d');

const WIDTH = canvas.width;
const HEIGHT = canvas.height;

const keys = {};

const mouse = {
    x: WIDTH / 2,
    y: HEIGHT / 2,
    down: false
};

// SELECTION

let selectedCharacter = 'nova';
let selectedWeapon = 'pistol';

const characterData = {
    nova: {
        name: 'Nova',
        emoji: '🧑‍🚀',
        health: 100,
        speed: 260,
        damageBonus: 0,
        color: '#3b82f6'
    },

    shadow: {
        name: 'Shadow',
        emoji: '🥷',
        health: 80,
        speed: 340,
        damageBonus: 0,
        color: '#a855f7'
    },

    titan: {
        name: 'Titan',
        emoji: '🦾',
        health: 160,
        speed: 190,
        damageBonus: 0,
        color: '#f59e0b'
    },

    ranger: {
        name: 'Ranger',
        emoji: '🪖',
        health: 100,
        speed: 250,
        damageBonus: 0.25,
        color: '#22c55e'
    }
};

const weaponData = {
    pistol: {
        name: 'Pistol',
        damage: 25,
        fireRate: 0.22,
        bulletSpeed: 650,
        pellets: 1,
        spread: 0,
        color: '#fbbf24'
    },

    smg: {
        name: 'SMG',
        damage: 12,
        fireRate: 0.08,
        bulletSpeed: 700,
        pellets: 1,
        spread: 0.04,
        color: '#60a5fa'
    },

    shotgun: {
        name: 'Shotgun',
        damage: 12,
        fireRate: 0.65,
        bulletSpeed: 600,
        pellets: 5,
        spread: 0.28,
        color: '#fb923c'
    },

    rifle: {
        name: 'Assault Rifle',
        damage: 35,
        fireRate: 0.15,
        bulletSpeed: 850,
        pellets: 1,
        spread: 0.015,
        color: '#4ade80'
    }
};

// SELECTION EVENTS

document.querySelectorAll('[data-character]').forEach(card => {

    card.addEventListener('click', () => {

        document.querySelectorAll('[data-character]')
            .forEach(c => c.classList.remove('selected'));

        card.classList.add('selected');

        selectedCharacter = card.dataset.character;

        updateLoadoutSummary();
    });
});

document.querySelectorAll('[data-weapon]').forEach(card => {

    card.addEventListener('click', () => {

        document.querySelectorAll('[data-weapon]')
            .forEach(c => c.classList.remove('selected'));

        card.classList.add('selected');

        selectedWeapon = card.dataset.weapon;

        updateLoadoutSummary();
    });
});

function updateLoadoutSummary() {
    const character = characterData[selectedCharacter];
    const weapon = weaponData[selectedWeapon];

    document.getElementById('loadoutSummary').innerHTML =
        `Selected: <strong>${character.name}</strong> · <strong>${weapon.name}</strong>`;
}

// GAME STATE

let gameRunning = false;
let pausedForUpgrade = false;

let lastTime = 0;
let deltaTime = 0;

let score = 0;
let kills = 0;
let wave = 1;
let survivalTime = 0;

let spawnTimer = 0;
let shootTimer = 0;
let waveTimer = 0;
let bossSpawned = false;

let enemies = [];
let bullets = [];
let enemyBullets = [];
let powerups = [];
let particles = [];

let toastTimer = 0;
let upgradeMilestone = 10;

let highScore = Number(
    localStorage.getItem('battleArenaHighScore') || 0
);

let boss = null;

const player = {
    x: WIDTH / 2,
    y: HEIGHT / 2,
    radius: 16,
    speed: 260,
    health: 100,
    maxHealth: 100,
    damage: 25,
    fireRate: 0.22,
    bulletSpeed: 650,
    pellets: 1,
    spread: 0,
    bulletColor: '#fbbf24',
    invulnerable: 0,
    angle: 0,
    characterColor: '#3b82f6',
    damageBonus: 0
};

// UI

const scoreDisplay = document.getElementById('score');
const killsDisplay = document.getElementById('kills');
const waveDisplay = document.getElementById('wave');
const timeDisplay = document.getElementById('time');

const healthBar = document.getElementById('healthBar');
const healthText = document.getElementById('healthText');

const bossContainer = document.getElementById('bossContainer');
const bossBar = document.getElementById('bossBar');
const bossText = document.getElementById('bossText');

const gameOverOverlay = document.getElementById('gameOverOverlay');
const upgradeOverlay = document.getElementById('upgradeOverlay');
const upgradeList = document.getElementById('upgradeList');
const toast = document.getElementById('toast');

const loadoutScreen = document.getElementById('loadoutScreen');
const gameArea = document.getElementById('gameArea');

document.getElementById('startBattleBtn').addEventListener('click', startGame);
document.getElementById('restartBtn').addEventListener('click', startGame);

document.getElementById('backLoadoutBtn').addEventListener('click', () => {
    gameRunning = false;

    gameArea.classList.remove('active');
    loadoutScreen.style.display = 'block';

    gameOverOverlay.classList.add('hidden');
});

// MOUSE

canvas.addEventListener('mousemove', e => {
    const rect = canvas.getBoundingClientRect();

    mouse.x = (e.clientX - rect.left) * WIDTH / rect.width;
    mouse.y = (e.clientY - rect.top) * HEIGHT / rect.height;
});

canvas.addEventListener('mousedown', () => {
    mouse.down = true;
});

window.addEventListener('mouseup', () => {
    mouse.down = false;
});

canvas.addEventListener('mouseleave', () => {
    mouse.down = false;
});

// KEYBOARD

window.addEventListener('keydown', e => {
    const key = e.key.toLowerCase();

    keys[key] = true;

    if (['arrowup','arrowdown','arrowleft','arrowright',' '].includes(key)) {
        e.preventDefault();
    }
});

window.addEventListener('keyup', e => {
    keys[e.key.toLowerCase()] = false;
});

// START GAME

function startGame() {
    resetGame();

    gameRunning = true;
    pausedForUpgrade = false;

    loadoutScreen.style.display = 'none';
    gameArea.classList.add('active');

    gameOverOverlay.classList.add('hidden');
    upgradeOverlay.classList.remove('active');

    lastTime = performance.now();
}

// RESET

function resetGame() {
    score = 0;
    kills = 0;
    wave = 1;
    survivalTime = 0;

    spawnTimer = 0;
    shootTimer = 0;
    waveTimer = 0;
    bossSpawned = false;

    upgradeMilestone = 10;

    enemies = [];
    bullets = [];
    enemyBullets = [];
    powerups = [];
    particles = [];

    boss = null;

    const character = characterData[selectedCharacter];
    const weapon = weaponData[selectedWeapon];

    player.x = WIDTH / 2;
    player.y = HEIGHT / 2;

    player.maxHealth = character.health;
    player.health = character.health;

    player.speed = character.speed;

    player.damageBonus = character.damageBonus;

    player.characterColor = character.color;

    player.damage = weapon.damage * (1 + player.damageBonus);
    player.fireRate = weapon.fireRate;
    player.bulletSpeed = weapon.bulletSpeed;
    player.pellets = weapon.pellets;
    player.spread = weapon.spread;
    player.bulletColor = weapon.color;

    player.invulnerable = 0;

    document.getElementById('playerNameLabel').textContent =
        '❤️ ' + character.name.toUpperCase();

    document.getElementById('currentWeaponLabel').textContent =
        weapon.name;

    updateUI();
}

// UI UPDATE

function updateUI() {
    scoreDisplay.textContent = score;
    killsDisplay.textContent = kills;
    waveDisplay.textContent = wave;
    timeDisplay.textContent = Math.floor(survivalTime) + 's';

    healthText.textContent =
        Math.ceil(player.health) + ' / ' + player.maxHealth;

    healthBar.style.width =
        Math.max(0, player.health / player.maxHealth * 100) + '%';

    if (player.health > player.maxHealth * .6) {
        healthBar.style.background = '#22c55e';
    } else if (player.health > player.maxHealth * .3) {
        healthBar.style.background = '#f59e0b';
    } else {
        healthBar.style.background = '#ef4444';
    }

    if (boss) {
        bossContainer.classList.add('active');

        bossText.textContent =
            Math.ceil(boss.health) + ' / ' + boss.maxHealth;

        bossBar.style.width =
            Math.max(0, boss.health / boss.maxHealth * 100) + '%';
    } else {
        bossContainer.classList.remove('active');
    }
}

// ENEMIES

function randomEdgePosition() {
    const side = Math.floor(Math.random() * 4);

    if (side === 0) return { x: Math.random() * WIDTH, y: -40 };
    if (side === 1) return { x: WIDTH + 40, y: Math.random() * HEIGHT };
    if (side === 2) return { x: Math.random() * WIDTH, y: HEIGHT + 40 };

    return { x: -40, y: Math.random() * HEIGHT };
}

function spawnEnemy() {
    const pos = randomEdgePosition();

    const typeRoll = Math.random();

    let enemy;

    if (wave >= 3 && typeRoll < .25) {

        enemy = {
            x: pos.x,
            y: pos.y,
            radius: 20,
            health: 60 + wave * 10,
            maxHealth: 60 + wave * 10,
            speed: 75 + wave * 4,
            damage: 15,
            color: '#f59e0b',
            type: 'tank',
            points: 200,
            hitFlash: 0,
            dead: false
        };

    } else if (typeRoll < .55) {

        enemy = {
            x: pos.x,
            y: pos.y,
            radius: 12,
            health: 25 + wave * 5,
            maxHealth: 25 + wave * 5,
            speed: 150 + wave * 5,
            damage: 10,
            color: '#fb7185',
            type: 'fast',
            points: 150,
            hitFlash: 0,
            dead: false
        };

    } else {

        enemy = {
            x: pos.x,
            y: pos.y,
            radius: 16,
            health: 40 + wave * 5,
            maxHealth: 40 + wave * 5,
            speed: 90 + wave * 4,
            damage: 10,
            color: '#ef4444',
            type: 'normal',
            points: 100,
            hitFlash: 0,
            dead: false
        };
    }

    enemies.push(enemy);
}

// BOSS

function spawnBoss() {
    const pos = randomEdgePosition();

    boss = {
        x: pos.x,
        y: pos.y,
        radius: 42,
        health: 1000 + wave * 250,
        maxHealth: 1000 + wave * 250,
        speed: 65 + wave * 3,
        damage: 20,
        shootTimer: 1,
        color: '#a855f7',
        hitFlash: 0
    };

    bossSpawned = true;

    showToast('☠ BOSS HAS ENTERED THE ARENA!');
}

function bossShoot() {
    if (!boss) return;

    boss.shootTimer -= deltaTime;

    if (boss.shootTimer <= 0) {
        boss.shootTimer = 1.3;

        const angle = Math.atan2(
            player.y - boss.y,
            player.x - boss.x
        );

        for (let i = -1; i <= 1; i++) {
            const spread = angle + i * .22;

            enemyBullets.push({
                x: boss.x,
                y: boss.y,
                vx: Math.cos(spread) * 240,
                vy: Math.sin(spread) * 240,
                radius: 8,
                damage: 12,
                life: 4,
                color: '#c084fc'
            });
        }
    }
}

// POWERUPS

function spawnPowerup(x, y, type) {
    powerups.push({
        x: x,
        y: y,
        radius: 14,
        type: type,
        life: 12
    });
}

// PARTICLES

function createParticles(x, y, color, amount = 8) {
    for (let i = 0; i < amount; i++) {

        const angle = Math.random() * Math.PI * 2;
        const speed = Math.random() * 180 + 40;

        particles.push({
            x: x,
            y: y,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed,
            life: Math.random() * .5 + .3,
            maxLife: .8,
            radius: Math.random() * 4 + 2,
            color: color
        });
    }
}

// SHOOTING

function shoot() {
    if (shootTimer > 0) return;

    shootTimer = player.fireRate;

    const angle = Math.atan2(
        mouse.y - player.y,
        mouse.x - player.x
    );

    player.angle = angle;

    for (let i = 0; i < player.pellets; i++) {

        const offset = player.pellets === 1
            ? 0
            : (i - (player.pellets - 1) / 2) * player.spread;

        const bulletAngle = angle + offset;

        bullets.push({
            x: player.x + Math.cos(bulletAngle) * 20,
            y: player.y + Math.sin(bulletAngle) * 20,
            vx: Math.cos(bulletAngle) * player.bulletSpeed,
            vy: Math.sin(bulletAngle) * player.bulletSpeed,
            radius: selectedWeapon === 'shotgun' ? 4 : 5,
            damage: player.damage,
            life: 1.5,
            color: player.bulletColor
        });
    }

    createParticles(
        player.x + Math.cos(angle) * 20,
        player.y + Math.sin(angle) * 20,
        player.bulletColor,
        3
    );
}

// UPDATE

function update(dt) {
    if (!gameRunning || pausedForUpgrade) return;

    deltaTime = dt;

    survivalTime += dt;
    waveTimer += dt;

    shootTimer = Math.max(0, shootTimer - dt);
    player.invulnerable = Math.max(0, player.invulnerable - dt);

    // MOVEMENT

    let dx = 0;
    let dy = 0;

    if (keys['w'] || keys['arrowup']) dy -= 1;
    if (keys['s'] || keys['arrowdown']) dy += 1;
    if (keys['a'] || keys['arrowleft']) dx -= 1;
    if (keys['d'] || keys['arrowright']) dx += 1;

    if (dx !== 0 || dy !== 0) {

        const length = Math.sqrt(dx * dx + dy * dy);

        dx /= length;
        dy /= length;

        player.x += dx * player.speed * dt;
        player.y += dy * player.speed * dt;
    }

    player.x = Math.max(
        player.radius,
        Math.min(WIDTH - player.radius, player.x)
    );

    player.y = Math.max(
        player.radius,
        Math.min(HEIGHT - player.radius, player.y)
    );

    player.angle = Math.atan2(
        mouse.y - player.y,
        mouse.x - player.x
    );

    // SHOOT

    if (mouse.down || keys[' ']) {
        shoot();
    }

    // WAVE

    if (waveTimer >= 25 && !boss && !bossSpawned) {
        spawnBoss();
    }

    if (waveTimer >= 40 && !boss && bossSpawned) {
        wave++;
        waveTimer = 0;
        bossSpawned = false;

        showToast('🌊 WAVE ' + wave);
    }

    // ENEMY SPAWN

    spawnTimer += dt;

    const spawnRate = Math.max(.35, 1.2 - wave * .08);

    if (spawnTimer >= spawnRate && !boss) {
        spawnEnemy();
        spawnTimer = 0;
    }

    // ENEMY MOVEMENT

    enemies.forEach(enemy => {

        if (enemy.dead) return;

        const angle = Math.atan2(
            player.y - enemy.y,
            player.x - enemy.x
        );

        enemy.x += Math.cos(angle) * enemy.speed * dt;
        enemy.y += Math.sin(angle) * enemy.speed * dt;

        enemy.hitFlash = Math.max(0, enemy.hitFlash - dt);

        const dist = Math.hypot(
            player.x - enemy.x,
            player.y - enemy.y
        );

        if (dist < player.radius + enemy.radius) {
            damagePlayer(enemy.damage);
        }
    });

    // BOSS

    if (boss) {

        const angle = Math.atan2(
            player.y - boss.y,
            player.x - boss.x
        );

        boss.x += Math.cos(angle) * boss.speed * dt;
        boss.y += Math.sin(angle) * boss.speed * dt;

        boss.hitFlash = Math.max(0, boss.hitFlash - dt);

        const dist = Math.hypot(
            player.x - boss.x,
            player.y - boss.y
        );

        if (dist < player.radius + boss.radius) {
            damagePlayer(boss.damage);
        }

        bossShoot();
    }

    // BULLETS

    bullets.forEach(bullet => {
        bullet.x += bullet.vx * dt;
        bullet.y += bullet.vy * dt;
        bullet.life -= dt;
    });

    enemyBullets.forEach(bullet => {
        bullet.x += bullet.vx * dt;
        bullet.y += bullet.vy * dt;
        bullet.life -= dt;

        const dist = Math.hypot(
            player.x - bullet.x,
            player.y - bullet.y
        );

        if (dist < player.radius + bullet.radius) {
            damagePlayer(bullet.damage);
            bullet.life = 0;
        }
    });

    // COLLISIONS

    bullets.forEach(bullet => {

        if (bullet.life <= 0) return;

        enemies.forEach(enemy => {

            if (enemy.dead || bullet.life <= 0) return;

            const dist = Math.hypot(
                bullet.x - enemy.x,
                bullet.y - enemy.y
            );

            if (dist < bullet.radius + enemy.radius) {

                enemy.health -= bullet.damage;
                bullet.life = 0;
                enemy.hitFlash = .1;

                createParticles(
                    bullet.x,
                    bullet.y,
                    bullet.color,
                    3
                );

                if (enemy.health <= 0) {

                    enemy.dead = true;

                    score += enemy.points;
                    kills++;

                    createParticles(
                        enemy.x,
                        enemy.y,
                        enemy.color,
                        12
                    );

                    if (Math.random() < .18) {
                        spawnPowerup(enemy.x, enemy.y, 'health');
                    }

                    if (Math.random() < .12) {
                        spawnPowerup(enemy.x, enemy.y, 'damage');
                    }

                    if (kills >= upgradeMilestone) {
                        upgradeMilestone += 10;
                        showUpgradeMenu();
                    }
                }
            }
        });

        if (boss && bullet.life > 0) {

            const dist = Math.hypot(
                bullet.x - boss.x,
                bullet.y - boss.y
            );

            if (dist < bullet.radius + boss.radius) {

                boss.health -= bullet.damage;
                bullet.life = 0;
                boss.hitFlash = .1;

                createParticles(
                    bullet.x,
                    bullet.y,
                    '#a78bfa',
                    5
                );

                if (boss.health <= 0) {

                    createParticles(
                        boss.x,
                        boss.y,
                        '#a855f7',
                        60
                    );

                    score += 1000;
                    kills += 5;

                    boss = null;
                    bossSpawned = false;

                    wave++;
                    waveTimer = 0;

                    player.health = Math.min(
                        player.maxHealth,
                        player.health + 30
                    );

                    showToast('🏆 BOSS DEFEATED! +1000 SCORE');
                }
            }
        }
    });

    // POWERUPS

    powerups.forEach(powerup => {

        powerup.life -= dt;

        const dist = Math.hypot(
            player.x - powerup.x,
            player.y - powerup.y
        );

        if (dist < player.radius + powerup.radius) {

            if (powerup.type === 'health') {

                player.health = Math.min(
                    player.maxHealth,
                    player.health + 30
                );

                showToast('❤️ +30 HEALTH');
            }

            if (powerup.type === 'damage') {

                player.damage += 10;

                showToast('⚡ +10 DAMAGE');
            }

            powerup.life = 0;

            createParticles(
                powerup.x,
                powerup.y,
                '#22c55e',
                15
            );
        }
    });

    // PARTICLES

    particles.forEach(p => {

        p.x += p.vx * dt;
        p.y += p.vy * dt;

        p.vx *= .97;
        p.vy *= .97;

        p.life -= dt;
    });

    // CLEAN UP

    enemies = enemies.filter(e => !e.dead);

    bullets = bullets.filter(b =>
        b.life > 0 &&
        b.x > -50 &&
        b.x < WIDTH + 50 &&
        b.y > -50 &&
        b.y < HEIGHT + 50
    );

    enemyBullets = enemyBullets.filter(b =>
        b.life > 0 &&
        b.x > -50 &&
        b.x < WIDTH + 50 &&
        b.y > -50 &&
        b.y < HEIGHT + 50
    );

    powerups = powerups.filter(p => p.life > 0);
    particles = particles.filter(p => p.life > 0);

    updateUI();

    if (player.health <= 0) {
        endGame();
    }
}

// PLAYER DAMAGE

function damagePlayer(amount) {
    if (player.invulnerable > 0 || !gameRunning) return;

    player.health -= amount;
    player.invulnerable = .45;

    createParticles(
        player.x,
        player.y,
        '#ef4444',
        10
    );

    if (player.health <= 0) {
        player.health = 0;
    }

    updateUI();
}

// TOAST

function showToast(message) {
    toast.textContent = message;
    toast.classList.add('active');

    toastTimer = 2;
}

// UPGRADES

function showUpgradeMenu() {
    if (!gameRunning || pausedForUpgrade) return;

    pausedForUpgrade = true;

    const upgrades = [
        {
            emoji: '⚡',
            title: 'Rapid Fire',
            desc: 'Shoot 20% faster',
            action: () => {
                player.fireRate = Math.max(
                    .05,
                    player.fireRate * .8
                );
            }
        },
        {
            emoji: '💥',
            title: 'Heavy Bullets',
            desc: '+15 bullet damage',
            action: () => {
                player.damage += 15;
            }
        },
        {
            emoji: '🏃',
            title: 'Speed Boost',
            desc: '+40 movement speed',
            action: () => {
                player.speed += 40;
            }
        },
        {
            emoji: '❤️',
            title: 'Health Upgrade',
            desc: '+30 max health and heal',
            action: () => {
                player.maxHealth += 30;

                player.health = Math.min(
                    player.maxHealth,
                    player.health + 30
                );
            }
        },
        {
            emoji: '🔫',
            title: 'Bullet Speed',
            desc: '+150 projectile speed',
            action: () => {
                player.bulletSpeed += 150;
            }
        },
        {
            emoji: '🛡️',
            title: 'Recovery',
            desc: 'Restore 50 health',
            action: () => {
                player.health = Math.min(
                    player.maxHealth,
                    player.health + 50
                );
            }
        }
    ];

    const selected = [];

    while (selected.length < 3) {

        const randomUpgrade = upgrades[
            Math.floor(Math.random() * upgrades.length)
        ];

        if (!selected.includes(randomUpgrade)) {
            selected.push(randomUpgrade);
        }
    }

    upgradeList.innerHTML = '';

    selected.forEach(upgrade => {

        const card = document.createElement('div');

        card.className = 'upgrade-card';

        card.innerHTML = `
            <div class="emoji">${upgrade.emoji}</div>
            <h3>${upgrade.title}</h3>
            <span>${upgrade.desc}</span>
        `;

        card.addEventListener('click', () => {

            upgrade.action();

            upgradeOverlay.classList.remove('active');
            pausedForUpgrade = false;

            showToast('UPGRADE ACQUIRED!');
            updateUI();
        });

        upgradeList.appendChild(card);
    });

    upgradeOverlay.classList.add('active');
}

// GAME OVER

function endGame() {
    gameRunning = false;
    pausedForUpgrade = false;

    if (score > highScore) {
        highScore = score;

        localStorage.setItem(
            'battleArenaHighScore',
            highScore
        );
    }

    document.getElementById('finalStats').innerHTML = `
        Character: <strong>${characterData[selectedCharacter].name}</strong><br>
        Weapon: <strong>${weaponData[selectedWeapon].name}</strong><br>
        Score: <strong>${score}</strong><br>
        Kills: <strong>${kills}</strong><br>
        Wave: <strong>${wave}</strong><br>
        Survival: <strong>${Math.floor(survivalTime)} seconds</strong><br>
        High Score: <strong>${highScore}</strong>
    `;

    gameOverOverlay.classList.remove('hidden');
    upgradeOverlay.classList.remove('active');
}

// DRAW GRID

function drawGrid() {
    ctx.strokeStyle = 'rgba(30, 50, 80, .35)';
    ctx.lineWidth = 1;

    for (let x = 0; x <= WIDTH; x += 40) {

        ctx.beginPath();
        ctx.moveTo(x, 0);
        ctx.lineTo(x, HEIGHT);
        ctx.stroke();
    }

    for (let y = 0; y <= HEIGHT; y += 40) {

        ctx.beginPath();
        ctx.moveTo(0, y);
        ctx.lineTo(WIDTH, y);
        ctx.stroke();
    }

    ctx.strokeStyle = '#334155';
    ctx.lineWidth = 4;

    ctx.strokeRect(3, 3, WIDTH - 6, HEIGHT - 6);
}

// PLAYER DRAW

function drawPlayer() {
    ctx.save();

    ctx.translate(player.x, player.y);
    ctx.rotate(player.angle);

    // Weapon

    ctx.fillStyle = '#94a3b8';

    ctx.fillRect(0, -5, 27, 10);

    ctx.fillStyle = '#e2e8f0';

    ctx.fillRect(12, -3, 20, 6);

    // Weapon accent

    ctx.fillStyle = player.bulletColor;

    ctx.fillRect(22, -2, 10, 4);

    // Body glow

    ctx.shadowBlur = 20;
    ctx.shadowColor = player.characterColor;

    // Body

    ctx.beginPath();

    ctx.arc(
        0,
        0,
        player.radius,
        0,
        Math.PI * 2
    );

    ctx.fillStyle = player.invulnerable > 0
        ? '#ffffff'
        : player.characterColor;

    ctx.fill();

    ctx.lineWidth = 3;
    ctx.strokeStyle = '#ffffff';
    ctx.stroke();

    ctx.shadowBlur = 0;

    // Inner core

    ctx.beginPath();

    ctx.arc(
        0,
        0,
        6,
        0,
        Math.PI * 2
    );

    ctx.fillStyle = '#ffffff';
    ctx.fill();

    ctx.restore();
}

// ENEMIES DRAW

function drawEnemies() {

    enemies.forEach(enemy => {

        ctx.save();

        ctx.translate(enemy.x, enemy.y);

        ctx.shadowBlur = 15;
        ctx.shadowColor = enemy.color;

        ctx.beginPath();

        ctx.arc(
            0,
            0,
            enemy.radius,
            0,
            Math.PI * 2
        );

        ctx.fillStyle = enemy.hitFlash > 0
            ? '#ffffff'
            : enemy.color;

        ctx.fill();

        ctx.shadowBlur = 0;

        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 2;

        ctx.stroke();

        // Eyes

        ctx.fillStyle = '#ffffff';

        ctx.beginPath();

        ctx.arc(-5, -3, 3, 0, Math.PI * 2);
        ctx.arc(5, -3, 3, 0, Math.PI * 2);

        ctx.fill();

        ctx.fillStyle = '#111827';

        ctx.beginPath();

        ctx.arc(-5, -3, 1.5, 0, Math.PI * 2);
        ctx.arc(5, -3, 1.5, 0, Math.PI * 2);

        ctx.fill();

        ctx.restore();

        // HEALTH BAR

        const barWidth = enemy.radius * 2;

        ctx.fillStyle = '#1f2937';

        ctx.fillRect(
            enemy.x - barWidth / 2,
            enemy.y - enemy.radius - 10,
            barWidth,
            5
        );

        ctx.fillStyle = '#22c55e';

        ctx.fillRect(
            enemy.x - barWidth / 2,
            enemy.y - enemy.radius - 10,
            barWidth * Math.max(0, enemy.health / enemy.maxHealth),
            5
        );
    });
}

// BOSS DRAW

function drawBoss() {
    if (!boss) return;

    ctx.save();

    ctx.translate(boss.x, boss.y);

    ctx.shadowBlur = 30;
    ctx.shadowColor = '#a855f7';

    ctx.beginPath();

    ctx.arc(
        0,
        0,
        boss.radius,
        0,
        Math.PI * 2
    );

    ctx.fillStyle = boss.hitFlash > 0
        ? '#ffffff'
        : '#7e22ce';

    ctx.fill();

    ctx.strokeStyle = '#e9d5ff';
    ctx.lineWidth = 4;

    ctx.stroke();

    ctx.shadowBlur = 0;

    ctx.beginPath();

    ctx.arc(
        0,
        0,
        boss.radius * .65,
        0,
        Math.PI * 2
    );

    ctx.strokeStyle = '#c084fc';
    ctx.lineWidth = 5;

    ctx.stroke();

    ctx.fillStyle = '#fef2f2';

    ctx.beginPath();

    ctx.arc(-12, -8, 8, 0, Math.PI * 2);
    ctx.arc(12, -8, 8, 0, Math.PI * 2);

    ctx.fill();

    ctx.fillStyle = '#dc2626';

    ctx.beginPath();

    ctx.arc(-12, -8, 4, 0, Math.PI * 2);
    ctx.arc(12, -8, 4, 0, Math.PI * 2);

    ctx.fill();

    ctx.restore();
}

// BULLETS

function drawBullets() {

    bullets.forEach(bullet => {

        ctx.beginPath();

        ctx.arc(
            bullet.x,
            bullet.y,
            bullet.radius,
            0,
            Math.PI * 2
        );

        ctx.fillStyle = bullet.color;

        ctx.shadowBlur = 15;
        ctx.shadowColor = bullet.color;

        ctx.fill();

        ctx.shadowBlur = 0;
    });
}

// ENEMY BULLETS

function drawEnemyBullets() {

    enemyBullets.forEach(bullet => {

        ctx.beginPath();

        ctx.arc(
            bullet.x,
            bullet.y,
            bullet.radius,
            0,
            Math.PI * 2
        );

        ctx.fillStyle = bullet.color || '#ef4444';

        ctx.shadowBlur = 15;
        ctx.shadowColor = bullet.color || '#ef4444';

        ctx.fill();

        ctx.shadowBlur = 0;
    });
}

// POWERUPS

function drawPowerups() {

    powerups.forEach(powerup => {

        ctx.save();

        ctx.shadowBlur = 20;
        ctx.shadowColor = '#22c55e';

        ctx.beginPath();

        ctx.arc(
            powerup.x,
            powerup.y,
            powerup.radius,
            0,
            Math.PI * 2
        );

        ctx.fillStyle = '#166534';
        ctx.fill();

        ctx.strokeStyle = '#4ade80';
        ctx.lineWidth = 3;

        ctx.stroke();

        ctx.shadowBlur = 0;

        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 16px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        ctx.fillText(
            powerup.type === 'health' ? '+' : '⚡',
            powerup.x,
            powerup.y
        );

        ctx.restore();
    });
}

// PARTICLES

function drawParticles() {

    particles.forEach(p => {

        ctx.globalAlpha = Math.max(
            0,
            p.life / p.maxLife
        );

        ctx.beginPath();

        ctx.arc(
            p.x,
            p.y,
            p.radius,
            0,
            Math.PI * 2
        );

        ctx.fillStyle = p.color;
        ctx.fill();
    });

    ctx.globalAlpha = 1;
}

// DRAW

function draw() {
    ctx.clearRect(0, 0, WIDTH, HEIGHT);

    ctx.fillStyle = '#0b1220';

    ctx.fillRect(0, 0, WIDTH, HEIGHT);

    drawGrid();
    drawPowerups();
    drawParticles();
    drawBullets();
    drawEnemyBullets();
    drawEnemies();
    drawBoss();

    if (gameRunning) {
        drawPlayer();
    }

    // WAVE LABEL

    ctx.fillStyle = 'rgba(255,255,255,.07)';

    ctx.fillRect(15, 15, 130, 35);

    ctx.fillStyle = '#e2e8f0';
    ctx.font = 'bold 16px Arial';
    ctx.textAlign = 'left';

    ctx.fillText('WAVE ' + wave, 28, 38);
}

// LOOP

function gameLoop(timestamp) {

    const dt = Math.min(
        (timestamp - lastTime) / 1000,
        .033
    );

    lastTime = timestamp;

    if (gameRunning && !pausedForUpgrade) {
        update(dt);
    }

    if (toastTimer > 0) {

        toastTimer -= dt;

        if (toastTimer <= 0) {
            toast.classList.remove('active');
        }
    }

    draw();

    requestAnimationFrame(gameLoop);
}

requestAnimationFrame(gameLoop);

</script>

</body>
</html>