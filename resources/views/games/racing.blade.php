<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic Bike Racing | GameZone</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #080d18;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .racing-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 25px 15px;
        }

        .racing-header {
            width: 100%;
            max-width: 1050px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .brand {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #fff;
        }

        .brand span {
            color: #38bdf8;
        }

        .back-btn {
            text-decoration: none;
            color: #cbd5e1;
            background: #151e30;
            border: 1px solid #26344b;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #26344b;
            color: white;
        }

        .racing-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .racing-title .eyebrow {
            color: #38bdf8;
            letter-spacing: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .racing-title h1 {
            font-size: clamp(26px, 5vw, 42px);
            font-weight: 900;
            text-transform: uppercase;
        }

        .racing-title h1 span {
            color: #38bdf8;
        }

        .racing-title p {
            color: #94a3b8;
            margin-top: 10px;
            font-size: 14px;
        }

        .game-container {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr 270px;
            gap: 20px;
            align-items: start;
        }

        .game-frame {
            background: #101827;
            border: 1px solid #26344b;
            border-radius: 18px;
            padding: 15px;
            box-shadow: 0 0 35px rgba(56, 189, 248, 0.08);
        }

        .canvas-wrapper {
            width: 100%;
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            background: #111827;
        }

        canvas {
            display: block;
            width: 100%;
            height: auto;
            background: #252a33;
        }

        .side-panel {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .panel-card {
            background: #101827;
            border: 1px solid #26344b;
            border-radius: 15px;
            padding: 20px;
        }

        .panel-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .score-value {
            font-size: 38px;
            font-weight: 900;
            color: #38bdf8;
        }

        .stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #26344b;
        }

        .stat-row:last-child {
            border-bottom: none;
        }

        .stat-row span:first-child {
            color: #94a3b8;
            font-size: 13px;
        }

        .stat-row span:last-child {
            font-weight: bold;
            color: #fff;
        }

        .game-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #38bdf8;
            color: #08111e;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.2s;
        }

        .game-btn:hover {
            background: #7dd3fc;
            transform: translateY(-2px);
        }

        .secondary-btn {
            background: #1e293b;
            color: #fff;
            border: 1px solid #334155;
        }

        .secondary-btn:hover {
            background: #334155;
        }

        .controls-info {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.8;
        }

        .controls-info strong {
            color: #38bdf8;
        }

        .key {
            display: inline-block;
            padding: 4px 8px;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            margin: 2px;
        }

        .game-message {
            position: absolute;
            inset: 0;
            background: rgba(5, 10, 20, 0.88);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            padding: 20px;
            z-index: 5;
        }

        .game-message h2 {
            font-size: 34px;
            font-weight: 900;
            margin-bottom: 12px;
        }

        .game-message h2 span {
            color: #38bdf8;
        }

        .game-message p {
            color: #cbd5e1;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .game-message button {
            max-width: 220px;
        }

        .hidden {
            display: none !important;
        }

        .mobile-controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 15px;
        }

        .mobile-btn {
            width: 75px;
            height: 65px;
            border-radius: 12px;
            border: 1px solid #334155;
            background: #1e293b;
            color: white;
            font-size: 26px;
            font-weight: bold;
            cursor: pointer;
            user-select: none;
            touch-action: manipulation;
        }

        .mobile-btn:active {
            background: #38bdf8;
            color: #08111e;
        }

        .footer {
            margin-top: 35px;
            color: #64748b;
            font-size: 12px;
            letter-spacing: 2px;
            text-align: center;
        }

        @media (max-width: 850px) {
            .game-container {
                grid-template-columns: 1fr;
            }

            .side-panel {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .score-card {
                grid-column: span 2;
            }
        }

        @media (max-width: 500px) {
            .racing-page {
                padding: 15px 10px;
            }

            .racing-header {
                margin-bottom: 20px;
            }

            .brand {
                font-size: 20px;
            }

            .back-btn {
                padding: 10px 12px;
                font-size: 12px;
            }

            .game-frame {
                padding: 8px;
            }

            .side-panel {
                grid-template-columns: 1fr;
            }

            .score-card {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>

<div class="racing-page">

    <!-- HEADER -->
    <header class="racing-header">
        <div class="brand">GAME<span>ZONE</span></div>

        <a href="{{ route('games') }}" class="back-btn">
            ← BACK TO GAMES
        </a>
    </header>

    <!-- TITLE -->
    <section class="racing-title">
        <p class="eyebrow">RACING • ARCADE</p>
        <h1>TRAFFIC <span>BIKE</span> RACING</h1>
        <p>Dodge the traffic. Survive the road. Beat your score.</p>
    </section>

    <!-- GAME -->
    <section class="game-container">

        <div class="game-frame">

            <div class="canvas-wrapper">

                <canvas id="gameCanvas" width="480" height="720"></canvas>

                <!-- START SCREEN -->
                <div class="game-message" id="startScreen">
                    <h2>READY TO <span>RACE?</span></h2>

                    <p>
                        Dodge the traffic and survive as long as you can.<br>
                        Don't crash!
                    </p>

                    <button class="game-btn" id="startBtn">
                        START RACING
                    </button>
                </div>

                <!-- GAME OVER -->
                <div class="game-message hidden" id="gameOverScreen">
                    <h2>GAME <span>OVER</span></h2>

                    <p>
                        You crashed!<br>
                        Score: <strong id="finalScore">0</strong><br>
                        Best: <strong id="finalBest">0</strong>
                    </p>

                    <button class="game-btn" id="restartBtn">
                        RACE AGAIN
                    </button>
                </div>

                <!-- PAUSE -->
                <div class="game-message hidden" id="pauseScreen">
                    <h2>GAME <span>PAUSED</span></h2>

                    <p>Take a break, racer.</p>

                    <button class="game-btn" id="resumeBtn">
                        RESUME
                    </button>
                </div>

            </div>

            <!-- MOBILE CONTROLS -->
            <div class="mobile-controls">
                <button class="mobile-btn" id="leftBtn">◀</button>
                <button class="mobile-btn" id="rightBtn">▶</button>
            </div>

        </div>

        <!-- SIDE PANEL -->
        <aside class="side-panel">

            <div class="panel-card score-card">
                <p class="panel-label">CURRENT SCORE</p>
                <div class="score-value" id="scoreDisplay">0</div>
            </div>

            <div class="panel-card">
                <p class="panel-label">RACE STATISTICS</p>

                <div class="stat-row">
                    <span>Best Score</span>
                    <span id="highScoreDisplay">0</span>
                </div>

                <div class="stat-row">
                    <span>Speed</span>
                    <span id="speedDisplay">0 km/h</span>
                </div>

                <div class="stat-row">
                    <span>Status</span>
                    <span id="statusDisplay">READY</span>
                </div>
            </div>

            <div class="panel-card">
                <p class="panel-label">CONTROLS</p>

                <div class="controls-info">
                    <p><strong>←</strong> or <strong>A</strong> - Move Left</p>
                    <p><strong>→</strong> or <strong>D</strong> - Move Right</p>
                    <p><strong>P</strong> - Pause / Resume</p>
                </div>
            </div>

            <div class="panel-card">
                <p class="panel-label">RACING TIP</p>

                <div class="controls-info">
                    Watch the incoming cars and switch lanes before they reach you. The longer you survive, the faster the road gets!
                </div>
            </div>

            <button class="game-btn secondary-btn" id="pauseBtn">
                PAUSE GAME
            </button>

            <button class="game-btn secondary-btn" id="resetBtn">
                RESTART GAME
            </button>

        </aside>

    </section>

    <footer class="footer">
        GAMEZONE • PLAY • COMPETE • WIN
    </footer>

</div>

<script>
    const canvas = document.getElementById('gameCanvas');
    const ctx = canvas.getContext('2d');

    const scoreDisplay = document.getElementById('scoreDisplay');
    const highScoreDisplay = document.getElementById('highScoreDisplay');
    const speedDisplay = document.getElementById('speedDisplay');
    const statusDisplay = document.getElementById('statusDisplay');

    const startScreen = document.getElementById('startScreen');
    const gameOverScreen = document.getElementById('gameOverScreen');
    const pauseScreen = document.getElementById('pauseScreen');

    const startBtn = document.getElementById('startBtn');
    const restartBtn = document.getElementById('restartBtn');
    const resumeBtn = document.getElementById('resumeBtn');
    const pauseBtn = document.getElementById('pauseBtn');
    const resetBtn = document.getElementById('resetBtn');

    const leftBtn = document.getElementById('leftBtn');
    const rightBtn = document.getElementById('rightBtn');

    const finalScore = document.getElementById('finalScore');
    const finalBest = document.getElementById('finalBest');

    const WIDTH = canvas.width;
    const HEIGHT = canvas.height;

    const ROAD_WIDTH = 300;
    const ROAD_LEFT = (WIDTH - ROAD_WIDTH) / 2;
    const ROAD_RIGHT = ROAD_LEFT + ROAD_WIDTH;

    const LANES = 3;
    const LANE_WIDTH = ROAD_WIDTH / LANES;

    let playerLane = 1;
    let playerX = 0;
    let playerY = HEIGHT - 145;

    let enemies = [];
    let score = 0;
    let highScore = Number(localStorage.getItem('gamezone_racing_highscore')) || 0;

    let speed = 10;
    let roadOffset = 0;
    let spawnTimer = 0;
    let animationId = null;

    let gameRunning = false;
    let gamePaused = false;
    let gameStarted = false;

    let lastTime = 0;

    const enemyColors = [
        '#ef4444',
        '#f59e0b',
        '#a855f7',
        '#ec4899',
        '#e5e7eb',
        '#14b8a6'
    ];

    function laneCenter(lane) {
        return ROAD_LEFT + lane * LANE_WIDTH + LANE_WIDTH / 2;
    }

    function updatePlayerPosition() {
        playerX = laneCenter(playerLane);
    }

    function updateScore() {
        scoreDisplay.textContent = score;
        highScoreDisplay.textContent = highScore;
    }

    function drawBackground() {
        // Grass
        ctx.fillStyle = '#173322';
        ctx.fillRect(0, 0, WIDTH, HEIGHT);

        // Road
        ctx.fillStyle = '#30343b';
        ctx.fillRect(ROAD_LEFT, 0, ROAD_WIDTH, HEIGHT);

        // Road edges
        ctx.fillStyle = '#f8fafc';
        ctx.fillRect(ROAD_LEFT + 5, 0, 4, HEIGHT);
        ctx.fillRect(ROAD_RIGHT - 9, 0, 4, HEIGHT);

        // Road lane markings
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 4;
        ctx.setLineDash([35, 30]);

        for (let i = 1; i < LANES; i++) {
            const x = ROAD_LEFT + i * LANE_WIDTH;

            ctx.beginPath();
            ctx.moveTo(x, -80 + roadOffset);
            ctx.lineTo(x, HEIGHT + 80);
            ctx.stroke();
        }

        ctx.setLineDash([]);

        // Side details
        drawRoadSideDetails();
    }

    function drawRoadSideDetails() {
        const sideWidth = ROAD_LEFT;

        for (let i = 0; i < 15; i++) {
            const y = ((i * 100 + roadOffset * 1.5) % (HEIGHT + 100)) - 50;

            ctx.fillStyle = '#24452d';

            // Left grass details
            ctx.fillRect(15, y, 25, 5);
            ctx.fillRect(sideWidth - 35, y + 20, 20, 5);

            // Right grass details
            ctx.fillRect(ROAD_RIGHT + 15, y + 40, 25, 5);
            ctx.fillRect(WIDTH - 40, y + 10, 20, 5);
        }
    }

    function drawBike(x, y, color, isPlayer = false) {
        ctx.save();
        ctx.translate(x, y);

        // Wheels
        ctx.fillStyle = '#080808';

        ctx.beginPath();
        ctx.roundRect(-13, -34, 26, 22, 7);
        ctx.fill();

        ctx.beginPath();
        ctx.roundRect(-13, 12, 26, 22, 7);
        ctx.fill();

        // Body
        ctx.fillStyle = color;

        ctx.beginPath();
        ctx.moveTo(0, -48);
        ctx.lineTo(17, -15);
        ctx.lineTo(13, 22);
        ctx.lineTo(-13, 22);
        ctx.lineTo(-17, -15);
        ctx.closePath();
        ctx.fill();

        // Seat
        ctx.fillStyle = '#111827';
        ctx.fillRect(-10, -15, 20, 24);

        // Headlight
        ctx.fillStyle = isPlayer ? '#fef08a' : '#f8fafc';

        ctx.beginPath();
        ctx.ellipse(0, -36, 7, 5, 0, 0, Math.PI * 2);
        ctx.fill();

        // Rider helmet
        ctx.fillStyle = isPlayer ? '#ffffff' : '#1e293b';

        ctx.beginPath();
        ctx.arc(0, -5, 10, 0, Math.PI * 2);
        ctx.fill();

        // Helmet visor
        ctx.fillStyle = '#38bdf8';
        ctx.fillRect(-6, -7, 12, 4);

        // Tail lights
        ctx.fillStyle = '#ef4444';
        ctx.fillRect(-10, 23, 5, 5);
        ctx.fillRect(5, 23, 5, 5);

        ctx.restore();
    }

    function drawCar(x, y, color) {
        ctx.save();
        ctx.translate(x, y);

        // Wheels
        ctx.fillStyle = '#050505';
        ctx.fillRect(-24, -45, 8, 25);
        ctx.fillRect(16, -45, 8, 25);
        ctx.fillRect(-24, 20, 8, 25);
        ctx.fillRect(16, 20, 8, 25);

        // Main body
        ctx.fillStyle = color;

        ctx.beginPath();
        ctx.roundRect(-27, -55, 54, 110, 12);
        ctx.fill();

        // Windshield
        ctx.fillStyle = '#9bd9ff';

        ctx.beginPath();
        ctx.roundRect(-19, -35, 38, 25, 6);
        ctx.fill();

        // Rear window
        ctx.fillStyle = '#7db4d8';

        ctx.beginPath();
        ctx.roundRect(-19, 15, 38, 23, 6);
        ctx.fill();

        // Headlights
        ctx.fillStyle = '#fef08a';
        ctx.fillRect(-20, -51, 10, 6);
        ctx.fillRect(10, -51, 10, 6);

        // Tail lights
        ctx.fillStyle = '#ef4444';
        ctx.fillRect(-20, 45, 10, 6);
        ctx.fillRect(10, 45, 10, 6);

        ctx.restore();
    }

    function drawPlayer() {
        drawBike(playerX, playerY, '#38bdf8', true);
    }

    function drawEnemies() {
        enemies.forEach(enemy => {
            if (enemy.type === 'car') {
                drawCar(enemy.x, enemy.y, enemy.color);
            } else {
                drawBike(enemy.x, enemy.y, enemy.color, false);
            }
        });
    }

    function spawnEnemy() {
        let lane = Math.floor(Math.random() * LANES);

        // Avoid spawning repeatedly in the same lane at the same position
        const tooClose = enemies.some(enemy =>
            enemy.lane === lane && enemy.y < 150
        );

        if (tooClose) return;

        const isCar = Math.random() > 0.25;

        enemies.push({
            lane: lane,
            x: laneCenter(lane),
            y: -100,
            type: isCar ? 'car' : 'bike',
            color: enemyColors[Math.floor(Math.random() * enemyColors.length)],
            speed: isCar ? 0 : 1.5
        });
    }

    function moveEnemies(delta) {
    enemies.forEach(enemy => {
        enemy.y += (speed + enemy.speed) * delta * 1.8;
    });

    enemies = enemies.filter(enemy => enemy.y < HEIGHT + 120);
}

    function checkCollision() {
        const playerRect = {
            x: playerX - 18,
            y: playerY - 45,
            width: 36,
            height: 75
        };

        for (const enemy of enemies) {
            let enemyRect;

            if (enemy.type === 'car') {
                enemyRect = {
                    x: enemy.x - 27,
                    y: enemy.y - 55,
                    width: 54,
                    height: 110
                };
            } else {
                enemyRect = {
                    x: enemy.x - 18,
                    y: enemy.y - 48,
                    width: 36,
                    height: 75
                };
            }

            const collision =
                playerRect.x < enemyRect.x + enemyRect.width &&
                playerRect.x + playerRect.width > enemyRect.x &&
                playerRect.y < enemyRect.y + enemyRect.height &&
                playerRect.y + playerRect.height > enemyRect.y;

            if (collision) {
                endGame();
                return;
            }
        }
    }

    function moveLeft() {
        if (!gameRunning || gamePaused) return;

        if (playerLane > 0) {
            playerLane--;
            updatePlayerPosition();
        }
    }

    function moveRight() {
        if (!gameRunning || gamePaused) return;

        if (playerLane < LANES - 1) {
            playerLane++;
            updatePlayerPosition();
        }
    }

function update(delta) {
    if (!gameRunning || gamePaused) return;

    roadOffset += speed * delta * 1.8;

    if (roadOffset >= 65) {
        roadOffset = 0;
    }

    // Faster speed progression
    speed = Math.min(10 + score / 100, 24);

    // Faster score progression
    score += Math.floor(delta * speed * 2);

    // Faster enemy spawning
    spawnTimer += delta;

    const spawnInterval = Math.max(0.45, 1.0 - score / 2000);

    if (spawnTimer >= spawnInterval) {
        spawnEnemy();
        spawnTimer = 0;
    }

    moveEnemies(delta);
    checkCollision();

    if (gameRunning) {
        updateScore();
        speedDisplay.textContent = Math.round(speed * 25) + ' km/h';
    }
}

    function draw() {
        drawBackground();
        drawEnemies();
        drawPlayer();
    }

    function gameLoop(timestamp) {
        if (!gameRunning || gamePaused) return;

        const delta = Math.min((timestamp - lastTime) / 1000, 0.05);
        lastTime = timestamp;

        update(delta);
        draw();

        if (gameRunning && !gamePaused) {
            animationId = requestAnimationFrame(gameLoop);
        }
    }

    function startGame() {
        cancelAnimationFrame(animationId);

        score = 0;
        speed = 20;
        spawnTimer = 0;
        roadOffset = 0;
        playerLane = 1;
        enemies = [];

        updatePlayerPosition();
        updateScore();

        gameRunning = true;
        gamePaused = false;
        gameStarted = true;

        startScreen.classList.add('hidden');
        gameOverScreen.classList.add('hidden');
        pauseScreen.classList.add('hidden');

        statusDisplay.textContent = 'RACING';
        pauseBtn.textContent = 'PAUSE GAME';

        lastTime = performance.now();

        draw();

        animationId = requestAnimationFrame(gameLoop);
    }

    function pauseGame() {
        if (!gameStarted || !gameRunning) return;

        gamePaused = true;
        cancelAnimationFrame(animationId);

        pauseScreen.classList.remove('hidden');
        statusDisplay.textContent = 'PAUSED';
        pauseBtn.textContent = 'RESUME GAME';
    }

    function resumeGame() {
        if (!gameRunning || !gamePaused) return;

        gamePaused = false;
        pauseScreen.classList.add('hidden');

        statusDisplay.textContent = 'RACING';
        pauseBtn.textContent = 'PAUSE GAME';

        lastTime = performance.now();

        animationId = requestAnimationFrame(gameLoop);
    }

    function endGame() {
        gameRunning = false;
        gamePaused = false;

        cancelAnimationFrame(animationId);

        if (score > highScore) {
            highScore = score;
            localStorage.setItem('gamezone_racing_highscore', highScore);
        }

        updateScore();

        finalScore.textContent = score;
        finalBest.textContent = highScore;

        highScoreDisplay.textContent = highScore;

        statusDisplay.textContent = 'CRASHED';
        speedDisplay.textContent = '0 km/h';

        gameOverScreen.classList.remove('hidden');
        pauseScreen.classList.add('hidden');

        pauseBtn.textContent = 'PAUSE GAME';

        draw();
    }

    function togglePause() {
        if (!gameStarted || !gameRunning) return;

        if (gamePaused) {
            resumeGame();
        } else {
            pauseGame();
        }
    }

    // KEYBOARD
    document.addEventListener('keydown', function(e) {

        if (['ArrowLeft', 'ArrowRight', ' '].includes(e.key)) {
            e.preventDefault();
        }

        if (e.key === 'ArrowLeft' || e.key.toLowerCase() === 'a') {
            moveLeft();
        }

        if (e.key === 'ArrowRight' || e.key.toLowerCase() === 'd') {
            moveRight();
        }

        if (e.key.toLowerCase() === 'p') {
            togglePause();
        }
    });

    // BUTTONS
    startBtn.addEventListener('click', startGame);
    restartBtn.addEventListener('click', startGame);
    resetBtn.addEventListener('click', startGame);

    resumeBtn.addEventListener('click', resumeGame);
    pauseBtn.addEventListener('click', togglePause);

    // MOBILE CONTROLS
    leftBtn.addEventListener('click', moveLeft);
    rightBtn.addEventListener('click', moveRight);

    // INITIAL DISPLAY
    updatePlayerPosition();
    highScoreDisplay.textContent = highScore;
    scoreDisplay.textContent = 0;
    speedDisplay.textContent = '0 km/h';
    statusDisplay.textContent = 'READY';

    draw();
</script>

</body>
</html>