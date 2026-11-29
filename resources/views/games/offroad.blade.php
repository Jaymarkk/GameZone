<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Offroad Madness | GameZone</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#090e17;color:white;font-family:Arial,sans-serif;min-height:100vh;overflow-x:hidden}
button{cursor:pointer;font-family:inherit}
.shell{max-width:1900px;margin:auto;padding:25px 30px}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:15px}
.brand{font-size:28px;font-weight:900;color:#f97316}
.brand span{color:white}
.back{text-decoration:none;color:#cbd5e1;background:#182233;border:1px solid #344256;padding:12px 18px;border-radius:10px}
.back:hover{background:#263449}
.intro{margin-bottom:25px}
.intro h1{font-size:38px;font-weight:900}
.intro p{color:#94a3b8;margin-top:8px;font-size:16px}
.layout{display:grid;grid-template-columns:390px minmax(0,1fr);gap:25px;align-items:start}
.panel{background:#121b29;border:1px solid #29374a;border-radius:16px;padding:25px}
.panel-title{font-size:19px;font-weight:bold;margin-bottom:18px}
.vehicle-list{display:grid;gap:14px}
.vehicle{display:flex;align-items:center;gap:15px;background:#0c1420;border:1px solid #2c394b;padding:18px;border-radius:12px;text-align:left;color:white;transition:.2s;width:100%}
.vehicle:hover{border-color:#f97316;transform:translateY(-2px)}
.vehicle.selected{border:2px solid #f97316;background:#292016}
.vehicle-icon{font-size:48px;min-width:65px;text-align:center}
.vehicle-name{font-weight:bold;font-size:16px}
.vehicle-desc{font-size:13px;color:#94a3b8;margin-top:5px}
.stat{margin-top:12px}
.stat-label{display:flex;justify-content:space-between;font-size:12px;color:#94a3b8;margin-bottom:6px}
.stat-track{height:9px;background:#263449;border-radius:10px;overflow:hidden}
.stat-fill{height:100%;background:#f97316;border-radius:10px}
.weapon-list{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.weapon{background:#0c1420;border:1px solid #29374a;color:white;border-radius:12px;padding:20px 12px;text-align:center;transition:.2s}
.weapon:hover{transform:translateY(-2px)}
.weapon.selected{border:2px solid #60a5fa;background:#172b43}
.weapon-icon{font-size:40px;margin-bottom:10px}
.weapon-name{font-size:14px;font-weight:bold}
.weapon-desc{font-size:12px;color:#94a3b8;margin-top:6px}
.start{width:100%;margin-top:22px;background:#f97316;color:#111827;border:none;border-radius:12px;padding:18px;font-weight:900;font-size:17px;transition:.2s}
.start:hover{background:#fb923c;transform:translateY(-2px)}
.game-panel{padding:20px}
.hud{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:10px 5px 20px}
.hud-item{background:#0c1420;border:1px solid #29374a;padding:14px 18px;border-radius:10px;min-width:120px;flex:1}
.hud-label{color:#94a3b8;font-size:12px;letter-spacing:1px}
.hud-value{font-size:23px;font-weight:bold;margin-top:6px}
.health-wrap{padding:0 5px 18px}
.health-top{display:flex;justify-content:space-between;font-size:14px;margin-bottom:8px}
.health-bar{height:12px;background:#263449;border-radius:10px;overflow:hidden}
.health-fill{height:100%;background:#22c55e;width:100%;transition:width .2s}
.canvas-wrap{position:relative;background:#30271c;border-radius:12px;overflow:hidden;border:1px solid #354256;width:100%}
canvas{display:block;width:100%;height:auto;aspect-ratio:16/15;background:#3e382b}
.overlay{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(3,7,14,.78);backdrop-filter:blur(4px);padding:20px;text-align:center}
.overlay.hidden{display:none}
.overlay-box{max-width:500px;background:#121b29;border:1px solid #354256;border-radius:18px;padding:40px;width:100%}
.overlay-box h2{font-size:36px;margin-bottom:15px;color:#f97316}
.overlay-box p{color:#cbd5e1;line-height:1.8;font-size:16px}
.overlay-btn{background:#f97316;color:#111827;border:none;border-radius:10px;padding:16px 25px;font-weight:bold;margin-top:22px;font-size:16px}
.overlay-btn:hover{background:#fb923c}
.controls{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}
.control{background:#0c1420;border:1px solid #29374a;border-radius:8px;padding:12px 15px;font-size:12px;color:#cbd5e1}
.mobile-controls{display:none}
.footer{text-align:center;color:#64748b;font-size:13px;padding:30px}

@media(min-width:1500px){
.shell{padding:30px 40px}
.layout{grid-template-columns:420px minmax(0,1fr);gap:30px}
.panel{padding:28px}
.game-panel{padding:22px}
}

@media(max-width:1200px){
.layout{grid-template-columns:320px minmax(0,1fr);gap:18px}
.shell{padding:20px}
.panel{padding:18px}
.hud-item{min-width:100px}
}

@media(max-width:950px){
.layout{grid-template-columns:1fr}
.vehicle-list{grid-template-columns:1fr 1fr}
}

@media(max-width:600px){
.shell{padding:14px}
.intro h1{font-size:27px}
.intro p{font-size:13px}
.vehicle-list{grid-template-columns:1fr}
.hud-item{min-width:75px;flex:1}
.hud-value{font-size:16px}
.hud-label{font-size:10px}
.game-panel{padding:8px}
.panel{padding:15px}
.mobile-controls{display:flex;justify-content:space-between;gap:12px;margin-top:15px}
.mobile-controls button{background:#182233;border:1px solid #344256;color:white;border-radius:12px;padding:17px;flex:1;font-size:18px}
.mobile-controls .fire{background:#7c2d12;border-color:#f97316}
.controls{display:none}
.weapon{padding:15px 10px}
}
</style>
</head>

<body>
<div class="shell">

    <div class="topbar">
        <div class="brand">GAME<span>ZONE</span></div>
        <a class="back" href="{{ route('games') }}">← Back to Games</a>
    </div>

    <div class="intro">
        <h1>🏜️ Offroad Madness</h1>
        <p>Choose your ride. Arm yourself. Survive the offroad.</p>
    </div>

    <div class="layout">

        <!-- GARAGE -->
        <aside class="panel">

            <div class="panel-title">🚙 VEHICLE GARAGE</div>

            <div class="vehicle-list">

                <button class="vehicle selected" data-vehicle="buggy">
                    <div class="vehicle-icon">🏎️</div>
                    <div>
                        <div class="vehicle-name">DUNE BUGGY</div>
                        <div class="vehicle-desc">Fast and agile</div>
                    </div>
                </button>

                <button class="vehicle" data-vehicle="jeep">
                    <div class="vehicle-icon">🚙</div>
                    <div>
                        <div class="vehicle-name">4X4 JEEP</div>
                        <div class="vehicle-desc">Balanced performance</div>
                    </div>
                </button>

                <button class="vehicle" data-vehicle="monster">
                    <div class="vehicle-icon">🚚</div>
                    <div>
                        <div class="vehicle-name">MONSTER TRUCK</div>
                        <div class="vehicle-desc">Heavy and powerful</div>
                    </div>
                </button>

                <button class="vehicle" data-vehicle="armored">
                    <div class="vehicle-icon">🛻</div>
                    <div>
                        <div class="vehicle-name">ARMORED TRUCK</div>
                        <div class="vehicle-desc">Maximum protection</div>
                    </div>
                </button>

            </div>

            <div id="vehicleStats" style="margin-top:20px"></div>

            <div class="panel-title" style="margin-top:28px">🔫 WEAPON LOADOUT</div>

            <div class="weapon-list">

                <button class="weapon selected" data-weapon="gun">
                    <div class="weapon-icon">🔫</div>
                    <div class="weapon-name">MACHINE GUN</div>
                    <div class="weapon-desc">Rapid fire</div>
                </button>

                <button class="weapon" data-weapon="rocket">
                    <div class="weapon-icon">🚀</div>
                    <div class="weapon-name">ROCKET</div>
                    <div class="weapon-desc">Heavy damage</div>
                </button>

                <button class="weapon" data-weapon="shotgun">
                    <div class="weapon-icon">💥</div>
                    <div class="weapon-name">SHOTGUN</div>
                    <div class="weapon-desc">Spread fire</div>
                </button>

                <button class="weapon" data-weapon="flame">
                    <div class="weapon-icon">🔥</div>
                    <div class="weapon-name">FLAME</div>
                    <div class="weapon-desc">Fire burst</div>
                </button>

            </div>

            <button class="start" id="startBtn">START OFFROAD RUN →</button>

        </aside>

        <!-- GAME -->
        <section class="panel game-panel">

            <div class="hud">
                <div class="hud-item">
                    <div class="hud-label">SCORE</div>
                    <div class="hud-value" id="score">0</div>
                </div>

                <div class="hud-item">
                    <div class="hud-label">DISTANCE</div>
                    <div class="hud-value" id="distance">0 m</div>
                </div>

                <div class="hud-item">
                    <div class="hud-label">COINS</div>
                    <div class="hud-value" id="coins">0</div>
                </div>

                <div class="hud-item">
                    <div class="hud-label">KILLS</div>
                    <div class="hud-value" id="kills">0</div>
                </div>

                <div class="hud-item">
                    <div class="hud-label">WEAPON</div>
                    <div class="hud-value" id="weaponHud">GUN</div>
                </div>
            </div>

            <div class="health-wrap">
                <div class="health-top">
                    <span>VEHICLE HEALTH</span>
                    <span id="healthText">100 / 100</span>
                </div>
                <div class="health-bar">
                    <div class="health-fill" id="healthFill"></div>
                </div>
            </div>

            <div class="canvas-wrap">
                <canvas id="gameCanvas" width="1280" height="1200"></canvas>

                <div class="overlay" id="startOverlay">
                    <div class="overlay-box">
                        <h2>OFFROAD MADNESS</h2>
                        <p>Prepare your vehicle and weapon. Survive the hostile offroad.</p>
                        <button class="overlay-btn" id="overlayStart">START RACE</button>
                    </div>
                </div>

                <div class="overlay hidden" id="pauseOverlay">
                    <div class="overlay-box">
                        <h2>PAUSED</h2>
                        <p>Your run is paused.</p>
                        <button class="overlay-btn" id="resumeBtn">RESUME</button>
                    </div>
                </div>

                <div class="overlay hidden" id="gameOverOverlay">
                    <div class="overlay-box">
                        <h2>RUN OVER</h2>
                        <p id="resultText">Your vehicle was destroyed.</p>
                        <button class="overlay-btn" id="restartBtn">TRY AGAIN</button>
                    </div>
                </div>
            </div>

            <div class="controls">
                <div class="control">W / ↑ ACCELERATE</div>
                <div class="control">S / ↓ BRAKE</div>
                <div class="control">A / ← LEFT</div>
                <div class="control">D / → RIGHT</div>
                <div class="control">SPACE SHOOT</div>
                <div class="control">SHIFT NITRO</div>
                <div class="control">1-4 WEAPONS</div>
                <div class="control">ESC PAUSE</div>
            </div>

            <div class="mobile-controls">
                <button id="mobileLeft">◀</button>
                <button id="mobileFire" class="fire">🔥</button>
                <button id="mobileRight">▶</button>
            </div>

        </section>
    </div>

    <div class="footer">© {{ date('Y') }} GameZone • Offroad Madness</div>

</div>

<script>
(() => {
'use strict';

const canvas = document.getElementById('gameCanvas');
const ctx = canvas.getContext('2d');

const W = canvas.width;
const H = canvas.height;

const road = {left:240,right:1040};

const vehicles = {
    buggy:{name:'Dune Buggy',icon:'🏎️',speed:8,armor:65,handling:9,hp:100,color:'#f97316'},
    jeep:{name:'4x4 Jeep',icon:'🚙',speed:6,armor:80,handling:7,hp:130,color:'#22c55e'},
    monster:{name:'Monster Truck',icon:'🚚',speed:5,armor:100,handling:5,hp:180,color:'#a855f7'},
    armored:{name:'Armored Truck',icon:'🛻',speed:4,armor:100,handling:4,hp:220,color:'#64748b'}
};

const weapons = {
    gun:{name:'MACHINE GUN',rate:150,damage:1,speed:9},
    rocket:{name:'ROCKET',rate:550,damage:5,speed:7},
    shotgun:{name:'SHOTGUN',rate:400,damage:2,speed:9},
    flame:{name:'FLAME',rate:90,damage:1,speed:6}
};

let selectedVehicle='buggy';
let selectedWeapon='gun';

let player={
    x:W/2,y:H-115,hp:100,maxHp:100,speed:0,vx:0,boost:100
};

let enemies=[],bullets=[],enemyBullets=[],rocks=[],particles=[],pickups=[];
let score=0,coins=0,kills=0,distance=0,worldSpeed=3,roadOffset=0;
let spawnTimer=0,rockTimer=0,pickupTimer=0,lastShot=0;
let running=false,paused=false,gameOver=false;
let lastTime=0,fireHeld=false,nitroActive=false,damageFlash=0;
let hitCooldown=0;

const keys={};

function drawStat(label,value,color){
    return `<div class="stat">
        <div class="stat-label"><span>${label}</span><span>${value}%</span></div>
        <div class="stat-track"><div class="stat-fill" style="width:${value}%;background:${color}"></div></div>
    </div>`;
}

function updateGarage(){

    const v=vehicles[selectedVehicle];

    document.getElementById('vehicleStats').innerHTML=`
        <div style="font-weight:bold;margin-bottom:12px;font-size:17px">${v.icon} ${v.name}</div>
        ${drawStat('SPEED',v.speed*10,'#f97316')}
        ${drawStat('ARMOR',v.armor,'#22c55e')}
        ${drawStat('HANDLING',v.handling*10,'#60a5fa')}
    `;

    document.querySelectorAll('.vehicle').forEach(btn=>{
        btn.classList.toggle('selected',btn.dataset.vehicle===selectedVehicle);
    });

    document.querySelectorAll('.weapon').forEach(btn=>{
        btn.classList.toggle('selected',btn.dataset.weapon===selectedWeapon);
    });
}

function updateHud(){

    document.getElementById('score').textContent=score;
    document.getElementById('distance').textContent=Math.floor(distance)+' m';
    document.getElementById('coins').textContent=coins;
    document.getElementById('kills').textContent=kills;
    document.getElementById('weaponHud').textContent=weapons[selectedWeapon].name;

    document.getElementById('healthText').textContent=
        Math.max(0,Math.ceil(player.hp))+' / '+player.maxHp;

    const fill=document.getElementById('healthFill');

    fill.style.width=Math.max(0,player.hp/player.maxHp*100)+'%';
    fill.style.background=player.hp>50?'#22c55e':player.hp>25?'#f59e0b':'#ef4444';
}

function resetGame(){

    player={
        x:W/2,y:H-115,
        hp:vehicles[selectedVehicle].hp,
        maxHp:vehicles[selectedVehicle].hp,
        speed:0,vx:0,boost:100
    };

    enemies=[];
    bullets=[];
    enemyBullets=[];
    rocks=[];
    particles=[];
    pickups=[];

    Object.keys(keys).forEach(key=>keys[key]=false);

    score=0;
    coins=0;
    kills=0;
    distance=0;
    worldSpeed=3;
    roadOffset=0;
    spawnTimer=0;
    rockTimer=0;
    pickupTimer=0;
    lastShot=0;
    damageFlash=0;
    hitCooldown=0;
    fireHeld=false;
    nitroActive=false;

    gameOver=false;
    paused=false;
    running=true;
    lastTime=0;

    document.getElementById('startOverlay').classList.add('hidden');
    document.getElementById('pauseOverlay').classList.add('hidden');
    document.getElementById('gameOverOverlay').classList.add('hidden');

    updateHud();
}

function startGame(){
    if(running&&!paused)return;
    resetGame();
}

function pauseGame(){
    if(!running||gameOver)return;
    paused=true;
    running=false;
    fireHeld=false;
    nitroActive=false;
    document.getElementById('pauseOverlay').classList.remove('hidden');
}

function resumeGame(){
    if(gameOver)return;
    paused=false;
    running=true;
    lastTime=0;
    document.getElementById('pauseOverlay').classList.add('hidden');
}

function endGame(){

    if(gameOver)return;

    running=false;
    gameOver=true;

    const highScore=Number(localStorage.getItem('offroadHighScore')||0);

    if(score>highScore){
        localStorage.setItem('offroadHighScore',score);
    }

    document.getElementById('resultText').innerHTML=
        `Score: <b>${score}</b><br>
        Distance: <b>${Math.floor(distance)} m</b><br>
        Coins: <b>${coins}</b><br>
        Enemies destroyed: <b>${kills}</b><br>
        Best Score: <b>${Math.max(score,highScore)}</b>`;

    document.getElementById('gameOverOverlay').classList.remove('hidden');
}

document.getElementById('startBtn').addEventListener('click',startGame);
document.getElementById('overlayStart').addEventListener('click',startGame);
document.getElementById('restartBtn').addEventListener('click',startGame);
document.getElementById('resumeBtn').addEventListener('click',resumeGame);

document.querySelectorAll('.vehicle').forEach(btn=>{
    btn.addEventListener('click',()=>{
        if(running)return;
        selectedVehicle=btn.dataset.vehicle;
        updateGarage();
        updateHud();
    });
});

document.querySelectorAll('.weapon').forEach(btn=>{
    btn.addEventListener('click',()=>{
        if(running)return;
        selectedWeapon=btn.dataset.weapon;
        updateGarage();
        updateHud();
    });
});

function selectWeapon(name){
    selectedWeapon=name;
    updateHud();
    updateGarage();
}

// INPUT

window.addEventListener('keydown',e=>{

    const key=e.key.toLowerCase();
    keys[key]=true;

    if(['arrowup','arrowdown','arrowleft','arrowright',' '].includes(key)){
        e.preventDefault();
    }

    if(key==='escape'){
        if(running)pauseGame();
        else if(paused)resumeGame();
    }

    if(key==='1')selectWeapon('gun');
    if(key==='2')selectWeapon('rocket');
    if(key==='3')selectWeapon('shotgun');
    if(key==='4')selectWeapon('flame');

    if(key===' ')fireHeld=true;
});

window.addEventListener('keyup',e=>{
    keys[e.key.toLowerCase()]=false;
    if(e.key===' ')fireHeld=false;
});

window.addEventListener('blur',()=>{
    fireHeld=false;
    nitroActive=false;
    Object.keys(keys).forEach(key=>keys[key]=false);
    if(running)pauseGame();
});

canvas.addEventListener('mousedown',e=>{
    if(e.button===0)fireHeld=true;
});

window.addEventListener('mouseup',()=>{
    fireHeld=false;
});

canvas.addEventListener('contextmenu',e=>e.preventDefault());

const mobileLeft=document.getElementById('mobileLeft');
const mobileRight=document.getElementById('mobileRight');
const mobileFire=document.getElementById('mobileFire');

function bindHold(button,key){

    button.addEventListener('touchstart',e=>{
        e.preventDefault();
        keys[key]=true;
    },{passive:false});

    button.addEventListener('touchend',e=>{
        e.preventDefault();
        keys[key]=false;
    },{passive:false});

    button.addEventListener('touchcancel',()=>{
        keys[key]=false;
    });

    button.addEventListener('mousedown',()=>{
        keys[key]=true;
    });

    button.addEventListener('mouseup',()=>{
        keys[key]=false;
    });

    button.addEventListener('mouseleave',()=>{
        keys[key]=false;
    });
}

bindHold(mobileLeft,'arrowleft');
bindHold(mobileRight,'arrowright');

mobileFire.addEventListener('touchstart',e=>{
    e.preventDefault();
    fireHeld=true;
},{passive:false});

mobileFire.addEventListener('touchend',e=>{
    e.preventDefault();
    fireHeld=false;
},{passive:false});

mobileFire.addEventListener('touchcancel',()=>{
    fireHeld=false;
});

mobileFire.addEventListener('mousedown',()=>{
    fireHeld=true;
});

mobileFire.addEventListener('mouseup',()=>{
    fireHeld=false;
});

mobileFire.addEventListener('mouseleave',()=>{
    fireHeld=false;
});

// DRAWING

function drawRoad(){

    ctx.fillStyle='#65533b';
    ctx.fillRect(0,0,W,H);

    ctx.fillStyle='#473b2c';
    ctx.fillRect(road.left,0,road.right-road.left,H);

    ctx.fillStyle='#8a7450';
    ctx.fillRect(road.left-12,0,12,H);
    ctx.fillRect(road.right,0,12,H);

    ctx.fillStyle='#aa8a5a';

    for(let y=-40;y<H;y+=100){
        ctx.fillRect(road.left+10,y+roadOffset%100,5,30);
        ctx.fillRect(road.right-15,y+roadOffset%100,5,30);
    }

    for(let i=0;i<15;i++){
        const y=(i*80+roadOffset*1.2)%H;
        drawTree(80,y);
        drawTree(1200,y+35);
    }

    for(let i=0;i<35;i++){
        const y=(i*31+roadOffset*1.5)%H;
        const x=road.left+30+((i*73)%(road.right-road.left-60));
        ctx.fillStyle='rgba(180,150,100,.12)';
        ctx.fillRect(x,y,12,2);
    }
}

function drawTree(x,y){

    ctx.fillStyle='#4a3723';
    ctx.fillRect(x-4,y,8,18);

    ctx.fillStyle='#394a2c';
    ctx.beginPath();
    ctx.arc(x,y-5,20,0,Math.PI*2);
    ctx.fill();

    ctx.fillStyle='#55683b';
    ctx.beginPath();
    ctx.arc(x-8,y-11,12,0,Math.PI*2);
    ctx.fill();
}

function drawVehicle(x,y,color,enemy=false){

    const size=enemy?42:58;

    ctx.save();
    ctx.translate(x,y);

    ctx.fillStyle='rgba(0,0,0,.25)';
    ctx.fillRect(-size/2+5,-size/2+7,size,size);

    ctx.fillStyle='#111111';
    ctx.fillRect(-size/2-4,-size/2+5,7,12);
    ctx.fillRect(size/2-3,-size/2+5,7,12);
    ctx.fillRect(-size/2-4,size/2-17,7,12);
    ctx.fillRect(size/2-3,size/2-17,7,12);

    ctx.fillStyle=color;
    ctx.beginPath();
    ctx.roundRect(-size/2,-size/2,size,size,8);
    ctx.fill();

    ctx.fillStyle='#263449';
    ctx.beginPath();
    ctx.roundRect(-size/2+7,-size/2+10,size-14,size-20,5);
    ctx.fill();

    ctx.fillStyle='#9cc9e5';
    ctx.fillRect(-size/2+9,-size/2+12,size-18,9);

    ctx.fillStyle='#facc15';
    ctx.fillRect(-size/2+5,-size/2+3,8,4);
    ctx.fillRect(size/2-13,-size/2+3,8,4);

    ctx.fillStyle='#ef4444';
    ctx.fillRect(-size/2+5,size/2-6,8,4);
    ctx.fillRect(size/2-13,size/2-6,8,4);

    ctx.restore();
}

function drawRock(rock){

    ctx.fillStyle='#77654c';

    ctx.beginPath();
    ctx.moveTo(rock.x-rock.size,rock.y+rock.size*.5);
    ctx.lineTo(rock.x-rock.size*.7,rock.y-rock.size*.5);
    ctx.lineTo(rock.x+rock.size*.2,rock.y-rock.size);
    ctx.lineTo(rock.x+rock.size,rock.y);
    ctx.lineTo(rock.x+rock.size*.6,rock.y+rock.size);
    ctx.closePath();
    ctx.fill();

    ctx.strokeStyle='#9b8565';
    ctx.lineWidth=2;
    ctx.stroke();
}

function drawBullet(b){

    ctx.save();
    ctx.fillStyle=b.color||'#facc15';
    ctx.shadowColor=b.color||'#facc15';
    ctx.shadowBlur=12;

    ctx.beginPath();
    ctx.arc(b.x,b.y,b.size||4,0,Math.PI*2);
    ctx.fill();
    ctx.restore();
}

function drawPickup(p){

    ctx.save();
    ctx.font='30px Arial';
    ctx.textAlign='center';
    ctx.textBaseline='middle';
    ctx.fillText(p.type==='coin'?'🪙':'❤️',p.x,p.y);
    ctx.restore();
}

// SPAWNING

function shoot(){

    const now=performance.now();
    const weapon=weapons[selectedWeapon];

    if(now-lastShot<weapon.rate)return;
    lastShot=now;

    if(selectedWeapon==='shotgun'){

        [-.20,-.10,0,.10,.20].forEach(angle=>{
            bullets.push({
                x:player.x,y:player.y-35,
                vx:Math.sin(angle)*7,
                vy:-weapon.speed,
                damage:weapon.damage,
                color:'#facc15',size:4
            });
        });

    }else{

        bullets.push({
            x:player.x,y:player.y-35,
            vx:0,vy:-weapon.speed,
            damage:weapon.damage,
            color:selectedWeapon==='rocket'?'#fb923c':
                selectedWeapon==='flame'?'#ef4444':'#facc15',
            size:selectedWeapon==='rocket'?7:4
        });
    }

    if(selectedWeapon==='flame'){
        for(let i=0;i<3;i++){
            particles.push({
                x:player.x+(Math.random()-0.5)*20,
                y:player.y-35,
                vx:(Math.random()-0.5)*3,
                vy:-Math.random()*5,
                life:20,color:'#f97316'
            });
        }
    }
}

function spawnEnemy(){

    const x=road.left+50+Math.random()*(road.right-road.left-100);
    const colors=['#ef4444','#a855f7','#38bdf8','#eab308'];

    enemies.push({
        x,y:-50,speed:2+Math.random()*2,
        hp:3,color:colors[Math.floor(Math.random()*colors.length)],
        shootTimer:Math.random()*1500
    });
}

function spawnRock(){

    rocks.push({
        x:road.left+50+Math.random()*(road.right-road.left-100),
        y:-30,size:12+Math.random()*15
    });
}

// FIXED PICKUP FUNCTION
function spawnPickup(){

    pickups.push({
        x:road.left+50+Math.random()*(road.right-road.left-100),
        y:-30,
        type:Math.random()>.35?'coin':'health'
    });
}

function createExplosion(x,y,color='#f97316'){

    for(let i=0;i<16;i++){
        particles.push({
            x,y,
            vx:(Math.random()-0.5)*7,
            vy:(Math.random()-0.5)*7,
            life:25+Math.random()*15,
            color
        });
    }
}

// DAMAGE HANDLING

function hitPlayer(damage){

    if(hitCooldown>0||gameOver)return;

    hitCooldown=500;

    const armor=vehicles[selectedVehicle].armor;
    const reduction=armor/200;
    const finalDamage=damage*(1-reduction);

    player.hp-=finalDamage;
    damageFlash=15;

    createExplosion(player.x,player.y,'#ef4444');

    if(player.hp<=0){
        player.hp=0;
        updateHud();
        endGame();
        return;
    }

    updateHud();
}

// UPDATE

function update(dt){

    if(!running||gameOver)return;

    const frame=dt/16.67;

    worldSpeed=3+Math.min(distance/500,5);

    const v=vehicles[selectedVehicle];

    const accelerate=keys['w']||keys['arrowup'];
    const brake=keys['s']||keys['arrowdown'];
    const left=keys['a']||keys['arrowleft'];
    const right=keys['d']||keys['arrowright'];

    nitroActive=!!(keys['shift']&&player.boost>0&&accelerate);

    if(nitroActive){
        player.boost=Math.max(0,player.boost-.35*frame);
    }else{
        player.boost=Math.min(100,player.boost+.12*frame);
    }

    let speedMultiplier=nitroActive?1.8:1;

    if(brake)speedMultiplier*=.55;
    if(accelerate)speedMultiplier*=1.25;

    const moveSpeed=(v.handling*1.15)*speedMultiplier;

    if(left)player.x-=moveSpeed*frame;
    if(right)player.x+=moveSpeed*frame;

    player.x=Math.max(road.left+40,Math.min(road.right-40,player.x));

    roadOffset+=worldSpeed*speedMultiplier*frame;
    distance+=worldSpeed*speedMultiplier*.04*frame;
    score+=Math.floor(worldSpeed*speedMultiplier*.15*frame);

    if(fireHeld)shoot();

    spawnTimer+=dt;
    rockTimer+=dt;
    pickupTimer+=dt;

    if(spawnTimer>1100-Math.min(distance,400)){
        spawnEnemy();
        spawnTimer=0;
    }

    if(rockTimer>1400){
        spawnRock();
        rockTimer=0;
    }

    if(pickupTimer>3500){
        spawnPickup();
        pickupTimer=0;
    }

    // PLAYER BULLETS
    bullets.forEach(b=>{
        b.x+=b.vx*frame;
        b.y+=b.vy*frame;
    });

    bullets=bullets.filter(b=>b.y>-50&&b.x>-20&&b.x<W+20);

    // ENEMY BULLETS
    enemyBullets.forEach(b=>{
        b.y+=b.vy*frame;
    });

    enemyBullets=enemyBullets.filter(b=>b.y<H+30);

    // ENEMY MOVEMENT
    enemies.forEach(e=>{
        e.y+=(worldSpeed+e.speed)*frame;
        e.shootTimer-=dt;

        if(e.shootTimer<=0&&e.y>0&&e.y<H-50){
            enemyBullets.push({
                x:e.x,y:e.y+20,vy:5,color:'#ef4444',size:5
            });
            e.shootTimer=1800+Math.random()*1200;
        }
    });

    // BULLET ENEMY COLLISIONS
    bullets.forEach(b=>{
        enemies.forEach(e=>{
            if(e.hp<=0||b.hit)return;

            if(Math.abs(b.x-e.x)<35&&Math.abs(b.y-e.y)<40){
                e.hp-=b.damage;
                b.hit=true;

                createExplosion(b.x,b.y,'#facc15');

                if(e.hp<=0){
                    e.dead=true;
                    kills++;
                    score+=100;
                    coins+=3;
                    createExplosion(e.x,e.y,e.color);
                }
            }
        });
    });

    bullets=bullets.filter(b=>!b.hit);
    enemies=enemies.filter(e=>!e.dead&&e.y<H+70);

    // PLAYER / ENEMY COLLISION
    enemies.forEach(e=>{
        if(!e.dead&&Math.abs(player.x-e.x)<45&&Math.abs(player.y-e.y)<55){
            e.dead=true;
            hitPlayer(18);
        }
    });

    enemies=enemies.filter(e=>!e.dead);

    // ENEMY PROJECTILES
    enemyBullets.forEach(b=>{
        if(!b.hit&&Math.abs(b.x-player.x)<30&&Math.abs(b.y-player.y)<40){
            b.hit=true;
            hitPlayer(8);
        }
    });

    enemyBullets=enemyBullets.filter(b=>!b.hit);

    // ROCKS
    rocks.forEach(r=>{
        r.y+=(worldSpeed+1)*frame;

        if(!r.hit&&Math.abs(r.x-player.x)<35&&Math.abs(r.y-player.y)<40){
            r.hit=true;
            hitPlayer(12);
        }
    });

    rocks=rocks.filter(r=>!r.hit&&r.y<H+50);

    // PICKUPS
    pickups.forEach(p=>{
        p.y+=(worldSpeed+1)*frame;

        if(!p.hit&&Math.abs(p.x-player.x)<40&&Math.abs(p.y-player.y)<45){

            if(p.type==='coin'){
                coins+=5;
                score+=50;
            }else{
                player.hp=Math.min(player.maxHp,player.hp+25);
            }

            p.hit=true;
        }
    });

    pickups=pickups.filter(p=>!p.hit&&p.y<H+40);

    // PARTICLES
    particles.forEach(p=>{
        p.x+=p.vx*frame;
        p.y+=p.vy*frame;
        p.life-=frame;
    });

    particles=particles.filter(p=>p.life>0);

    if(damageFlash>0)damageFlash-=frame;
    if(hitCooldown>0)hitCooldown-=dt;

    updateHud();
}

// RENDER

function render(){

    drawRoad();

    rocks.forEach(drawRock);
    pickups.forEach(drawPickup);

    enemies.forEach(e=>{
        drawVehicle(e.x,e.y,e.color,true);

        ctx.fillStyle='#111827';
        ctx.fillRect(e.x-20,e.y-35,40,6);

        ctx.fillStyle='#ef4444';
        ctx.fillRect(e.x-20,e.y-35,40*Math.max(0,e.hp/3),6);
    });

    bullets.forEach(drawBullet);
    enemyBullets.forEach(drawBullet);

    particles.forEach(p=>{
        ctx.globalAlpha=Math.min(1,p.life/20);
        ctx.fillStyle=p.color;
        ctx.beginPath();
        ctx.arc(p.x,p.y,4,0,Math.PI*2);
        ctx.fill();
        ctx.globalAlpha=1;
    });

    const v=vehicles[selectedVehicle];
    drawVehicle(player.x,player.y,v.color,false);

    // NITRO EFFECT
    if(nitroActive){
        ctx.fillStyle='#60a5fa';
        ctx.beginPath();
        ctx.moveTo(player.x-10,player.y+30);
        ctx.lineTo(player.x,player.y+55+Math.random()*10);
        ctx.lineTo(player.x+10,player.y+30);
        ctx.fill();
    }

    // NITRO BAR
    ctx.fillStyle='#111827';
    ctx.fillRect(20,H-35,180,12);

    ctx.fillStyle='#60a5fa';
    ctx.fillRect(20,H-35,180*(player.boost/100),12);

    ctx.fillStyle='white';
    ctx.font='bold 14px Arial';
    ctx.fillText('NITRO',20,H-48);

    // DAMAGE FLASH
    if(damageFlash>0){
        ctx.fillStyle='rgba(255,0,0,.15)';
        ctx.fillRect(0,0,W,H);
    }

    // WEAPON LABEL
    ctx.fillStyle='rgba(0,0,0,.4)';
    ctx.fillRect(W-210,20,190,55);

    ctx.fillStyle='white';
    ctx.font='bold 16px Arial';
    ctx.textAlign='right';
    ctx.fillText(weapons[selectedWeapon].name,W-35,52);
    ctx.textAlign='left';
}

// GAME LOOP
function loop(timestamp){

    const dt=lastTime?Math.min(timestamp-lastTime,50):16;
    lastTime=timestamp;

    if(running)update(dt);

    render();

    requestAnimationFrame(loop);
}

updateGarage();
updateHud();
render();
requestAnimationFrame(loop);

})();
</script>
</body>
</html>