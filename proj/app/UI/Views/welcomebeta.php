<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome - MyApp</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; image-rendering: pixelated; }

        html, body {
            width: 100%; height: 100%;
            overflow: hidden;
            background: #1a1a2e;
            font-family: 'Press Start 2P', monospace;
        }

        #mario-world {
            background: #5c94fc;
            width: 100vw;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* sky gradient layers */
        #mario-world::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, #3a7bd5 0%, #5c94fc 60%, #7ab0ff 100%);
            z-index: 0;
        }

        .pixcloud {
            position: absolute;
            width: 64px; height: 32px;
            background: white;
            animation: cloudMove linear infinite;
            z-index: 1;
        }
        .pixcloud::before {
            content: '';
            position: absolute;
            left: 14px; top: -18px;
            width: 36px; height: 20px;
            background: white;
            box-shadow: 14px 0 0 white;
        }
        .pixcloud:nth-child(1) { animation-duration: 30s; top: 8vh; }
        .pixcloud:nth-child(2) { animation-duration: 42s; animation-delay: -15s; top: 14vh; width:48px; height:24px; }
        .pixcloud:nth-child(3) { animation-duration: 36s; animation-delay: -8s;  top: 6vh; width:80px; height:40px; }
        .pixcloud:nth-child(4) { animation-duration: 50s; animation-delay: -25s; top: 18vh; }
        .pixcloud:nth-child(5) { animation-duration: 28s; animation-delay: -5s;  top: 10vh; width:56px; height:28px; }
        @keyframes cloudMove {
            from { transform: translateX(110vw); }
            to   { transform: translateX(-200px); }
        }

        /* hills in background */
        .hill {
            position: absolute;
            bottom: 48px;
            border-radius: 50% 50% 0 0;
            z-index: 1;
        }
        .hill1 { width: 300px; height: 140px; background: #4caf50; left: 5vw; }
        .hill2 { width: 200px; height: 100px; background: #43a047; left: 18vw; }
        .hill3 { width: 350px; height: 160px; background: #4caf50; right: 8vw; }
        .hill4 { width: 220px; height: 110px; background: #43a047; right: 22vw; }

        /* ground */
        #ground {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 48px;
            background: #e8a830;
            border-top: 8px solid #a85000;
            z-index: 3;
        }
        #ground::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 8px;
            background: repeating-linear-gradient(90deg, #c86800 0 48px, #a85000 48px 96px);
        }

        /* coin blocks */
        .coin-block {
            position: absolute;
            width: 56px; height: 56px;
            background: #e8a830;
            border: 4px solid #1a1a1a;
            border-bottom: 6px solid #7a4000;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            user-select: none;
            box-shadow: inset -4px -4px 0 #a85000, inset 4px 4px 0 #ffd060;
            transition: filter 0.1s;
            z-index: 4;
        }
        .coin-block:hover { filter: brightness(1.15); }
        .coin-block.hit { animation: blockHit 0.3s ease; }
        @keyframes blockHit {
            0%   { transform: translateY(0); }
            35%  { transform: translateY(-18px); }
            65%  { transform: translateY(-7px); }
            100% { transform: translateY(0); }
        }

        .coin-pop {
            position: absolute;
            font-size: 26px;
            pointer-events: none;
            animation: coinUp 0.75s ease forwards;
            z-index: 20;
        }
        .score-pop {
            position: absolute;
            color: #fff700;
            font-family: 'Press Start 2P', monospace;
            font-size: 11px;
            pointer-events: none;
            animation: scoreUp 0.85s ease forwards;
            z-index: 21;
            text-shadow: 2px 2px 0 #000;
        }
        @keyframes coinUp  { 0%{transform:translateY(0);opacity:1;} 60%{transform:translateY(-70px);opacity:1;} 100%{transform:translateY(-90px);opacity:0;} }
        @keyframes scoreUp { 0%{transform:translateY(0);opacity:1;} 100%{transform:translateY(-60px);opacity:0;} }

        /* Mario */
        #mario {
            position: absolute;
            bottom: 48px;
            width: 40px; height: 50px;
            z-index: 10;
        }
        #mario.walking .mario-svg {
            animation: walkCycle 0.18s steps(1) infinite;
        }
        @keyframes walkCycle {
            0%   { transform: scaleY(1)    translateY(0); }
            50%  { transform: scaleY(0.92) translateY(3px); }
            100% { transform: scaleY(1)    translateY(0); }
        }
        #mario.jumping .mario-svg             { transform: rotate(-15deg); }
        #mario.facing-left .mario-svg         { transform: scaleX(-1); }
        #mario.facing-left.jumping .mario-svg { transform: scaleX(-1) rotate(15deg); }
        .mario-svg { width:40px; height:50px; display:block; transition: transform 0.05s; }

        /* scorebar */
        #scorebar {
            position: absolute;
            top: 0; left: 0; right: 0;
            padding: 12px 32px;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(0,0,0,0.35);
            color: white; font-size: 10px;
            text-shadow: 2px 2px 0 #000;
            z-index: 15;
            letter-spacing: 1px;
        }
        #scorebar .hud-group { display:flex; gap:32px; }

        /* UI card */
        #ui-card {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -54%);
            background: rgba(10,10,30,0.93);
            border: 4px solid #ffd060;
            padding: 36px 44px;
            text-align: center;
            min-width: 320px;
            z-index: 12;
            box-shadow: 8px 8px 0 #000, 0 0 60px rgba(0,0,0,0.5);
        }
        #ui-card h2 {
            color: #ffd060; font-size: 16px; margin-bottom: 8px;
            text-shadow: 3px 3px 0 #a85000;
            letter-spacing: 2px;
        }
        #ui-card p  { color:#888; font-size:8px; margin-bottom:28px; line-height:2; }

        .mario-btn {
            display: block; width: 100%;
            padding: 14px 0; margin-bottom: 16px;
            font-family: 'Press Start 2P', monospace;
            font-size: 11px; cursor: pointer;
            border: none; text-decoration: none;
            text-align: center;
            transition: filter 0.1s;
            letter-spacing: 1px;
        }
        .btn-login  { background:#e83030;color:white;border-bottom:6px solid #7a0000;text-shadow:2px 2px 0 #000;box-shadow:4px 4px 0 #000; }
        .btn-signup { background:#22bb44;color:white;border-bottom:6px solid #006600;text-shadow:2px 2px 0 #000;box-shadow:4px 4px 0 #000;margin-bottom:0; }
        .mario-btn:hover  { filter:brightness(1.18); }
        .mario-btn:active { transform:translateY(3px); border-bottom-width:3px; }

        /* pipes */
        .pipe {
            position: absolute; bottom: 48px;
            width: 56px; background:#22bb44;
            border:4px solid #006600; border-bottom:none;
            z-index: 3;
        }
        .pipe-top {
            position:absolute; bottom:100%;
            left:-7px; right:-7px; height:20px;
            background:#22bb44; border:4px solid #006600;
        }

        /* brick blocks row */
        .brick {
            position: absolute;
            width: 48px; height: 48px;
            background: #c86428;
            border: 4px solid #1a1a1a;
            border-bottom: 6px solid #7a3000;
            z-index: 4;
            box-shadow: inset -3px -3px 0 #7a3000, inset 3px 3px 0 #e08040;
        }
    </style>
</head>
<body>

<div id="mario-world">

    <!-- HUD -->
    <div id="scorebar">
        <div class="hud-group">
            <span>MARIO</span>
            <span id="score-display">000000</span>
        </div>
        <div class="hud-group">
            <span>&#x2665;&#x2665;&#x2665;</span>
        </div>
        <div class="hud-group">
            <span>WORLD 1-1</span>
            <span id="time-display">TIME 300</span>
        </div>
    </div>

    <!-- clouds -->
    <div class="pixcloud"></div>
    <div class="pixcloud"></div>
    <div class="pixcloud"></div>
    <div class="pixcloud"></div>
    <div class="pixcloud"></div>

    <!-- hills -->
    <div class="hill hill1"></div>
    <div class="hill hill2"></div>
    <div class="hill hill3"></div>
    <div class="hill hill4"></div>

    <!-- brick row left -->
    <div class="brick" style="left:8vw;  bottom:220px;"></div>
    <div class="brick" style="left:calc(8vw + 52px); bottom:220px;"></div>
    <div class="brick" style="left:calc(8vw + 104px); bottom:220px;"></div>

    <!-- brick row right -->
    <div class="brick" style="right:8vw;  bottom:220px;"></div>
    <div class="brick" style="right:calc(8vw + 52px); bottom:220px;"></div>
    <div class="brick" style="right:calc(8vw + 104px); bottom:220px;"></div>

    <!-- coin blocks -->
    <div class="coin-block" id="block-login"  style="left:15vw;  bottom:300px;">?</div>
    <div class="coin-block" id="block-signup" style="right:15vw; bottom:300px;">?</div>

    <!-- pipes -->
    <div class="pipe" style="left:4vw;  height:90px;"><div class="pipe-top"></div></div>
    <div class="pipe" style="left:9vw;  height:120px;"><div class="pipe-top"></div></div>
    <div class="pipe" style="right:4vw; height:110px;"><div class="pipe-top"></div></div>
    <div class="pipe" style="right:9vw; height:80px;"><div class="pipe-top"></div></div>

    <!-- Mario -->
    <div id="mario">
        <svg class="mario-svg" viewBox="0 0 16 20" xmlns="http://www.w3.org/2000/svg">
            <rect x="4" y="0" width="8" height="2" fill="#e83030"/>
            <rect x="2" y="2" width="12" height="2" fill="#e83030"/>
            <rect x="2" y="4" width="10" height="2" fill="#f5c07a"/>
            <rect x="2" y="6" width="12" height="2" fill="#f5c07a"/>
            <rect x="6" y="4" width="2" height="2" fill="#1a1a1a"/>
            <rect x="10" y="4" width="2" height="2" fill="#1a1a1a"/>
            <rect x="4" y="6" width="8" height="2" fill="#8B4513"/>
            <rect x="2" y="8" width="12" height="4" fill="#e83030"/>
            <rect x="0" y="10" width="16" height="2" fill="#e83030"/>
            <rect x="2" y="12" width="5" height="4" fill="#1a6fd4"/>
            <rect x="9" y="12" width="5" height="4" fill="#1a6fd4"/>
            <rect x="0" y="16" width="6" height="4" fill="#1a6fd4"/>
            <rect x="10" y="16" width="6" height="4" fill="#1a6fd4"/>
            <rect x="3" y="13" width="2" height="2" fill="#ffd060"/>
            <rect x="11" y="13" width="2" height="2" fill="#ffd060"/>
            <rect x="0" y="18" width="8" height="2" fill="#8B4513"/>
            <rect x="8" y="18" width="8" height="2" fill="#8B4513"/>
        </svg>
    </div>

    <!-- UI Card -->
    <div id="ui-card">
        <h2>&#x2605; MYAPP &#x2605;</h2>
        <p>CHOOSE YOUR ADVENTURE<br>AND JUMP IN!</p>
        <a href="/proj/public/login.php"  class="mario-btn btn-login"  id="btn-login">&#x25B6; LOGIN</a>
        <a href="/proj/public/signup.php" class="mario-btn btn-signup" id="btn-signup">&#x2665; SIGN UP</a>
    </div>

    <div id="ground"></div>
</div>

<script>
(function(){
    const world   = document.getElementById('mario-world');
    const marioEl = document.getElementById('mario');
    const scoreEl = document.getElementById('score-display');
    const timeEl  = document.getElementById('time-display');

    let score = 0, timeLeft = 300;
    setInterval(()=>{ if(timeLeft>0){ timeLeft--; timeEl.textContent='TIME '+timeLeft; } }, 1000);
    function addScore(n){ score+=n; scoreEl.textContent=String(score).padStart(6,'0'); }

    const GROUND_BOTTOM = 48;
    const MARIO_WIDTH   = 40;

    let marioX = 80;
    let marioY = 0;
    let velY   = 0;
    let busy   = false;

    function setPos(){
        marioEl.style.left   = marioX + 'px';
        marioEl.style.bottom = (GROUND_BOTTOM + marioY) + 'px';
    }
    setPos();

    function spawnFX(blockEl){
        const wr = world.getBoundingClientRect();
        const br = blockEl.getBoundingClientRect();
        const cx = br.left - wr.left + 14;
        const cy = br.top  - wr.top  - 12;

        const coin = document.createElement('div');
        coin.className = 'coin-pop';
        coin.textContent = '🪙';
        coin.style.left = cx + 'px';
        coin.style.top  = cy + 'px';
        world.appendChild(coin);
        setTimeout(()=>coin.remove(), 800);

        const pts = document.createElement('div');
        pts.className = 'score-pop';
        pts.textContent = '+100';
        pts.style.left = (cx - 6) + 'px';
        pts.style.top  = (cy - 14) + 'px';
        world.appendChild(pts);
        setTimeout(()=>pts.remove(), 900);

        addScore(100);
    }

    function walkThenJump(blockEl, onDone){
        if(busy) return;
        busy = true;

        const wr      = world.getBoundingClientRect();
        const br      = blockEl.getBoundingClientRect();
        const targetX = (br.left - wr.left) + br.width / 2 - MARIO_WIDTH / 2;

        const WALK_SPEED = 4;

        marioEl.classList.add('walking');
        if(targetX > marioX) marioEl.classList.remove('facing-left');
        else                  marioEl.classList.add('facing-left');

        function walkStep(){
            const diff = targetX - marioX;
            if(Math.abs(diff) <= WALK_SPEED){
                marioX = targetX;
                setPos();
                marioEl.classList.remove('walking', 'facing-left');
                startJump();
                return;
            }
            marioX += diff > 0 ? WALK_SPEED : -WALK_SPEED;
            setPos();
            requestAnimationFrame(walkStep);
        }
        requestAnimationFrame(walkStep);

        function startJump(){
            const JUMP_VY = 16;
            const GRAVITY = 1.2;
            let hitBlock  = false;

            marioEl.classList.add('jumping');
            velY = JUMP_VY;

            function jumpStep(){
                velY   -= GRAVITY;
                marioY += velY;

                if(!hitBlock && marioY > 70){
                    hitBlock = true;
                    blockEl.classList.add('hit');
                    spawnFX(blockEl);
                    setTimeout(()=>blockEl.classList.remove('hit'), 350);
                }

                if(marioY <= 0){
                    marioY = 0; velY = 0;
                    marioEl.classList.remove('jumping');
                    setPos();
                    busy = false;
                    if(onDone) setTimeout(onDone, 120);
                    return;
                }

                setPos();
                requestAnimationFrame(jumpStep);
            }
            requestAnimationFrame(jumpStep);
        }
    }

    function handleAction(blockEl, href){
        walkThenJump(blockEl, ()=>{ window.location.href = href; });
    }

    document.getElementById('btn-login').addEventListener('click', function(e){
        e.preventDefault();
        handleAction(document.getElementById('block-login'), this.href);
    });
    document.getElementById('btn-signup').addEventListener('click', function(e){
        e.preventDefault();
        handleAction(document.getElementById('block-signup'), this.href);
    });
    document.getElementById('block-login').addEventListener('click', function(){
        handleAction(this, '/proj/public/login.php');
    });
    document.getElementById('block-signup').addEventListener('click', function(){
        handleAction(this, '/proj/public/signup.php');
    });

    // Idle hop
    setInterval(()=>{
        if(busy) return;
        busy = true;
        marioEl.classList.add('jumping');
        velY = 9;
        function hop(){
            velY   -= 0.9;
            marioY += velY;
            if(marioY <= 0){
                marioY = 0; velY = 0;
                marioEl.classList.remove('jumping');
                setPos(); busy = false;
                return;
            }
            setPos();
            requestAnimationFrame(hop);
        }
        requestAnimationFrame(hop);
    }, 4500);

})();
</script>

</body>
</html>