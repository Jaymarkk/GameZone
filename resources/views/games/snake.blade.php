<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake Game | GameZone</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background:
                radial-gradient(circle at top, #18213b 0%, #080b14 55%, #05070d 100%);
            color: #f8fafc;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
        }

        .game-wrapper {
            width: 100%;
            min-height: 100vh;
            padding: 35px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .game-container {
            width: 100%;
            max-width: 850px;
        }

        .topbar {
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
        }

        .brand span {
            color: #a855f7;
        }

        .back-btn {
            color: #cbd5e1;
            text-decoration: none;
            border: 1px solid #303b56;
            background: #111827;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            transition: .2s;
        }

        .back-btn:hover {
            background: #a855f7;
            color: white;
        }

        .heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: clamp(28px, 5vw, 42px);
            font-weight: 900;
            margin-bottom: 10px;
        }

        .heading h1 span {
            color: #a855f7;
        }

        .heading p {
            color: #94a3b8;
            font-size: 14px;
        }

        .game-card {
            background: rgba(15, 23, 42, .9);
            border: 1px solid #29344c;
            padding: 22px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .4);
        }

        .scoreboard {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .score-box {
            background: #0a1020;
            border: 1px solid #26334d;
            padding: 17px;
            border-radius: 12px;
            text-align: center;
        }

        .score-box p {
            font-size: 11px;
            color: #94a3b8;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .score-box h2 {
            font-size: 30px;
            color: #a855f7;
        }

        .score-box.high h2 {
            color: #22d3ee;
        }

        .canvas-wrapper {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            border: 1px solid #35415b;
            background: #050b16;
        }

        canvas {
            display: block;
            width: 100%;
            height: auto;
            background: #050b16;
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(5, 11, 22, .88);
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            backdrop-filter: blur(3px);
        }

        .overlay-content h2 {
            font-size: 32px;
            margin-bottom: 12px;
            color: #a855f7;
        }

        .overlay-content p {
            color: #cbd5e1;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .overlay.hidden {
            display: none;
        }

        .game-btn {
            background: linear-gradient(135deg, #9333ea, #6d28d9);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 13px 25px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 5px 20px rgba(147, 51, 234, .2);
        }

        .game-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 25px rgba(147, 51, 234, .4);
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .secondary-btn {
            background: #141d31;
            border: 1px solid #334155;
            color: #e2e8f0;
            padding: 12px 22px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
        }

        .secondary-btn:hover {
            border-color: #a855f7;
            color: #c084fc;
        }

        .instructions {
            margin-top: 22px;
            background: #0a1020;
            border: 1px solid #26334d;
            padding: 16px;
            border-radius: 12px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.8;
        }

        .instructions strong {
            color: #c084fc;
        }

        .mobile-controls {
            display: grid;
            grid-template-columns: repeat(3, 60px);
            grid-template-rows: repeat(2, 55px);
            gap: 8px;
            justify-content: center;
            margin-top: 20px;
        }

        .direction-btn {
            border: 1px solid #36445f;
            background: #131d32;
            color: #c084fc;
            border-radius: 12px;
            font-size: 23px;
            font-weight: bold;
            cursor: pointer;
            user-select: none;
            touch-action: manipulation;
        }

        .direction-btn:active {
            background: #9333ea;
            color: white;
        }

        .up {
            grid-column: 2;
            grid-row: 1;
        }

        .left {
            grid-column: 1;
            grid-row: 2;
        }

        .down {
            grid-column: 2;
            grid-row: 2;
        }

        .right {
            grid-column: 3;
            grid-row: 2;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 11px;
            letter-spacing: 2px;
            color: #475569;
        }

        @media (max-width: 600px) {
            .game-wrapper {
                padding: 20px 12px;
            }

            .game-card {
                padding: 13px;
            }

            .topbar {
                margin-bottom: 20px;
            }

            .brand {
                font-size: 20px;
            }

            .back-btn {
                padding: 8px 12px;
            }

            .score-box {
                padding: 12px;
            }

            .score-box h2 {
                font-size: 25px;
            }

            .controls {
                gap: 8px;
            }

            .secondary-btn, .game-btn {
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>

<div class="game-wrapper">
    <div class="game-container">

        <!-- HEADER -->
        <div class="topbar">
            <div class="brand">GAME<span>ZONE</span></div>

            <a href="{{ route('games') }}" class="back-btn">
                ← Game Library
            </a>
        </div>

        <!-- TITLE -->
        <div class="heading">
            <h1>SNAKE <span>GAME</span></h1>
            <p>Eat. Grow. Survive.</p>
        </div>

        <!-- GAME CARD -->
        <div class="game-card">

            <!-- SCORE -->
            <div class="scoreboard">
                <div class="score-box">
                    <p>YOUR SCORE</p>
                    <h2 id="score">0</h2>
                </div>

                <div class="score-box high">
                    <p>HIGH SCORE</p>
                    <h2 id="highScore">0</h2>
                </div>
            </div>

            <!-- CANVAS -->
            <div class="canvas-wrapper">

                <canvas id="gameCanvas" width="600" height="600"></canvas>

                <!-- OVERLAY -->
                <div class="overlay" id="overlay">
                    <div class="overlay-content">
                        <h2 id="overlayTitle">SNAKE GAME</h2>

                        <p id="overlayMessage">
                            Ready to play?<br>
                            Eat the food and avoid hitting yourself!
                        </p>

                        <button class="game-btn" id="startBtn">
                            START GAME
                        </button>
                    </div>
                </div>

            </div>

            <!-- BUTTONS -->
            <div class="controls">
                <button class="game-btn" id="restartBtn">
                    RESTART
                </button>

                <button class="secondary-btn" id="pauseBtn">
                    PAUSE
                </button>
            </div>

            <!-- MOBILE CONTROLS -->
            <div class="mobile-controls">
                <button class="direction-btn up" data-direction="up">↑</button>
                <button class="direction-btn left" data-direction="left">←</button>
                <button class="direction-btn down" data-direction="down">↓</button>
                <button class="direction-btn right" data-direction="right">→</button>
            </div>

            <!-- INSTRUCTIONS -->
            <div class="instructions">
                <strong>CONTROLS</strong><br>
                Use <strong>Arrow Keys</strong> or <strong>W A S D</strong>
                to move the snake.<br>
                Eat the food to earn points. Avoid walls and your own body!
            </div>

        </div>

        <div class="footer">
            PLAY • COMPETE • WIN
        </div>

    </div>
</div>

<script>
    const canvas = document.getElementById('gameCanvas');
    const ctx = canvas.getContext('2d');

    const scoreDisplay = document.getElementById('score');
    const highScoreDisplay = document.getElementById('highScore');

    const overlay = document.getElementById('overlay');
    const overlayTitle = document.getElementById('overlayTitle');
    const overlayMessage = document.getElementById('overlayMessage');
    const startBtn = document.getElementById('startBtn');

    const pauseBtn = document.getElementById('pauseBtn');
    const restartBtn = document.getElementById('restartBtn');

    const gridSize = 20;
    const tileCount = canvas.width / gridSize;

    let snake;
    let food;
    let dx;
    let dy;
    let nextDx;
    let nextDy;
    let score;
    let highScore = Number(localStorage.getItem('gamezone_snake_highscore')) || 0;

    let gameRunning = false;
    let gamePaused = false;
    let gameOver = false;
    let loop = null;

    highScoreDisplay.textContent = highScore;

    function resetGame() {
        snake = [
            {x: 10, y: 10},
            {x: 9, y: 10},
            {x: 8, y: 10}
        ];

        dx = 1;
        dy = 0;
        nextDx = 1;
        nextDy = 0;

        score = 0;

        scoreDisplay.textContent = score;

        gamePaused = false;
        gameOver = false;
        gameRunning = false;

        pauseBtn.textContent = 'PAUSE';

        createFood();
        drawGame();

        overlayTitle.textContent = 'SNAKE GAME';
        overlayMessage.innerHTML =
            'Ready to play?<br>Eat the food and avoid hitting yourself!';

        startBtn.textContent = 'START GAME';

        overlay.classList.remove('hidden');
    }

    function createFood() {
        do {
            food = {
                x: Math.floor(Math.random() * tileCount),
                y: Math.floor(Math.random() * tileCount)
            };
        } while (snake.some(segment =>
            segment.x === food.x && segment.y === food.y
        ));
    }

    function drawGame() {
        ctx.fillStyle = '#050b16';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // GRID
        ctx.strokeStyle = 'rgba(30, 41, 59, 0.35)';
        ctx.lineWidth = 1;

        for (let i = 0; i <= canvas.width; i += gridSize) {
            ctx.beginPath();
            ctx.moveTo(i, 0);
            ctx.lineTo(i, canvas.height);
            ctx.stroke();
        }

        for (let i = 0; i <= canvas.height; i += gridSize) {
            ctx.beginPath();
            ctx.moveTo(0, i);
            ctx.lineTo(canvas.width, i);
            ctx.stroke();
        }

        // FOOD
        ctx.fillStyle = '#f43f5e';
        ctx.shadowColor = '#fb7185';
        ctx.shadowBlur = 15;

        ctx.beginPath();
        ctx.arc(
            food.x * gridSize + gridSize / 2,
            food.y * gridSize + gridSize / 2,
            gridSize / 2 - 3,
            0,
            Math.PI * 2
        );

        ctx.fill();
        ctx.shadowBlur = 0;

        // SNAKE
        snake.forEach((segment, index) => {

            ctx.fillStyle = index === 0 ? '#c084fc' : '#9333ea';
            ctx.shadowColor = '#a855f7';
            ctx.shadowBlur = index === 0 ? 12 : 5;

            ctx.fillRect(
                segment.x * gridSize + 2,
                segment.y * gridSize + 2,
                gridSize - 4,
                gridSize - 4
            );

        });

        ctx.shadowBlur = 0;

        // EYES
        drawEyes();

    }

    function drawEyes() {
        const head = snake[0];

        ctx.fillStyle = '#ffffff';

        let eye1, eye2;

        if (dx === 1) {
            eye1 = {x: 14, y: 5};
            eye2 = {x: 14, y: 14};
        } else if (dx === -1) {
            eye1 = {x: 5, y: 5};
            eye2 = {x: 5, y: 14};
        } else if (dy === -1) {
            eye1 = {x: 5, y: 5};
            eye2 = {x: 14, y: 5};
        } else {
            eye1 = {x: 5, y: 14};
            eye2 = {x: 14, y: 14};
        }

        ctx.beginPath();

        ctx.arc(
            head.x * gridSize + eye1.x,
            head.y * gridSize + eye1.y,
            2,
            0,
            Math.PI * 2
        );

        ctx.arc(
            head.x * gridSize + eye2.x,
            head.y * gridSize + eye2.y,
            2,
            0,
            Math.PI * 2
        );

        ctx.fill();
    }

    function startGame() {
        if (gameOver) {
            resetGame();
        }

        if (gameRunning && gamePaused) {
            gamePaused = false;
            pauseBtn.textContent = 'PAUSE';
            overlay.classList.add('hidden');
            return;
        }

        if (gameRunning) return;

        gameRunning = true;
        gamePaused = false;

        overlay.classList.add('hidden');
        pauseBtn.textContent = 'PAUSE';

        clearInterval(loop);
        loop = setInterval(updateGame, 110);
    }

    function updateGame() {

        if (!gameRunning || gamePaused || gameOver) return;

        dx = nextDx;
        dy = nextDy;

        const head = {
            x: snake[0].x + dx,
            y: snake[0].y + dy
        };

        // WALL COLLISION
        if (
            head.x < 0 ||
            head.x >= tileCount ||
            head.y < 0 ||
            head.y >= tileCount
        ) {
            endGame();
            return;
        }

        const eating = head.x === food.x && head.y === food.y;

        // SELF COLLISION
        // Allow moving into the tail cell if the tail is about to move away.
        const collisionBody = eating ? snake : snake.slice(0, -1);

        if (collisionBody.some(segment =>
            segment.x === head.x && segment.y === head.y
        )) {
            endGame();
            return;
        }

        snake.unshift(head);

        if (eating) {
            score += 10;
            scoreDisplay.textContent = score;

            if (score > highScore) {
                highScore = score;
                highScoreDisplay.textContent = highScore;

                localStorage.setItem('gamezone_snake_highscore', highScore);
            }

            createFood();
        } else {
            snake.pop();
        }

        drawGame();
    }

    function endGame() {
        gameRunning = false;
        gamePaused = false;
        gameOver = true;

        clearInterval(loop);

        overlay.classList.remove('hidden');

        overlayTitle.textContent = 'GAME OVER';

        overlayMessage.innerHTML =
            'Your score: <strong style="color:#c084fc;">' +
            score +
            '</strong><br>Try again and beat your high score!';

        startBtn.textContent = 'PLAY AGAIN';
        pauseBtn.textContent = 'PAUSE';
    }

    function changeDirection(direction) {

        if (direction === 'up' && dy !== 1) {
            nextDx = 0;
            nextDy = -1;
        }

        if (direction === 'down' && dy !== -1) {
            nextDx = 0;
            nextDy = 1;
        }

        if (direction === 'left' && dx !== 1) {
            nextDx = -1;
            nextDy = 0;
        }

        if (direction === 'right' && dx !== -1) {
            nextDx = 1;
            nextDy = 0;
        }

    }

    // KEYBOARD
    document.addEventListener('keydown', function(event) {

        const key = event.key.toLowerCase();

        const keys = [
            'arrowup', 'arrowdown', 'arrowleft', 'arrowright',
            'w', 'a', 's', 'd', ' '
        ];

        if (keys.includes(key)) {
            event.preventDefault();
        }

        if (key === 'arrowup' || key === 'w') {
            changeDirection('up');
        }

        if (key === 'arrowdown' || key === 's') {
            changeDirection('down');
        }

        if (key === 'arrowleft' || key === 'a') {
            changeDirection('left');
        }

        if (key === 'arrowright' || key === 'd') {
            changeDirection('right');
        }

        if (key === ' ' && gameRunning) {
            togglePause();
        }

    });

    // MOBILE BUTTONS
    document.querySelectorAll('[data-direction]').forEach(button => {

        button.addEventListener('click', function() {
            changeDirection(this.dataset.direction);
        });

    });

    // START BUTTON
    startBtn.addEventListener('click', startGame);

    // RESTART
    restartBtn.addEventListener('click', function() {
        clearInterval(loop);
        resetGame();
        startGame();
    });

    // PAUSE
    function togglePause() {

        if (!gameRunning || gameOver) return;

        gamePaused = !gamePaused;

        pauseBtn.textContent = gamePaused ? 'RESUME' : 'PAUSE';

        if (gamePaused) {
            overlay.classList.remove('hidden');
            overlayTitle.textContent = 'GAME PAUSED';
            overlayMessage.textContent = 'Take a break. Resume when ready!';
            startBtn.textContent = 'RESUME GAME';
        } else {
            overlay.classList.add('hidden');
        }

    }

    pauseBtn.addEventListener('click', togglePause);

    // INITIAL GAME
    resetGame();
</script>

</body>
</html>
