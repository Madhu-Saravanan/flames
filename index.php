<!DOCTYPE html>
<html lang="en" ng-app="flamesApp">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FLAMES &mdash; Cupid&apos;s Love Calculator</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- DevTools & inspect guard — runs before Angular -->
<script>
(function(){
    document.addEventListener('contextmenu',function(e){e.preventDefault();return false;});
    document.addEventListener('keydown',function(e){
        var k=e.keyCode;
        var stop=(k===123)||(e.ctrlKey&&e.shiftKey&&([73,74,67,75,73].indexOf(k)>-1))||(e.ctrlKey&&([85,83,80].indexOf(k)>-1));
        if(stop){e.preventDefault();e.stopPropagation();return false;}
    },true);
    function checkDT(){
        var el=document.getElementById('_dtw');
        if(!el)return;
        var open=(window.outerWidth-window.innerWidth>160)||(window.outerHeight-window.innerHeight>160);
        el.style.display=open?'flex':'none';
    }
    setInterval(checkDT,700);
})();
</script>

<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
<style>
/* ── Reset & variables ─────────────────────────────────── */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  --pink:#ff6b9d;--pink-light:#ffb3cf;--pink-dark:#c94bb4;
  --blue:#4a90e2;--navy:#0a0a2e;
  --glass:rgba(255,255,255,.06);--border:rgba(255,107,157,.35);
  --text:#f0e6ff;--text-dim:rgba(240,230,255,.55);
}
html,body{min-height:100vh}
body{
  font-family:'Poppins',sans-serif;
  background:linear-gradient(135deg,var(--navy) 0%,#12103a 30%,#1a0a40 60%,#0d1535 100%);
  color:var(--text);overflow-x:hidden;
  user-select:none;-webkit-user-select:none;
}
input{user-select:text;-webkit-user-select:text;}
[ng\:cloak],[ng-cloak]{display:none!important}
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-thumb{background:var(--pink);border-radius:3px}
::-webkit-scrollbar-track{background:rgba(255,255,255,.05)}

/* ── Floating hearts ───────────────────────────────────── */
.hearts-bg{position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:0;overflow:hidden}
.hrt{position:absolute;bottom:-60px;animation:floatHeart linear infinite;opacity:0}
@keyframes floatHeart{
  0%{transform:translateY(0) rotate(0deg) scale(1);opacity:0}
  5%{opacity:.4}90%{opacity:.15}
  100%{transform:translateY(-110vh) rotate(720deg) scale(.5);opacity:0}
}
.hrt:nth-child(1){left:4%;font-size:18px;animation-duration:9s;animation-delay:0s}
.hrt:nth-child(2){left:13%;font-size:28px;animation-duration:12s;animation-delay:1.5s}
.hrt:nth-child(3){left:22%;font-size:14px;animation-duration:8s;animation-delay:3s}
.hrt:nth-child(4){left:33%;font-size:22px;animation-duration:11s;animation-delay:.8s}
.hrt:nth-child(5){left:44%;font-size:12px;animation-duration:10s;animation-delay:4s}
.hrt:nth-child(6){left:54%;font-size:32px;animation-duration:13s;animation-delay:2.2s}
.hrt:nth-child(7){left:63%;font-size:18px;animation-duration:9s;animation-delay:.3s}
.hrt:nth-child(8){left:73%;font-size:24px;animation-duration:11s;animation-delay:5s}
.hrt:nth-child(9){left:83%;font-size:16px;animation-duration:8s;animation-delay:1.8s}
.hrt:nth-child(10){left:91%;font-size:20px;animation-duration:12s;animation-delay:3.5s}
.hrt:nth-child(11){left:8%;font-size:10px;animation-duration:10s;animation-delay:6s}
.hrt:nth-child(12){left:38%;font-size:26px;animation-duration:14s;animation-delay:7s}
.hrt:nth-child(13){left:59%;font-size:15px;animation-duration:8s;animation-delay:8s}
.hrt:nth-child(14){left:78%;font-size:20px;animation-duration:11s;animation-delay:2.7s}
.hrt:nth-child(15){left:17%;font-size:30px;animation-duration:9s;animation-delay:9.5s}

/* ── Layout ────────────────────────────────────────────── */
.page-wrap{position:relative;z-index:1;max-width:820px;margin:0 auto;padding:20px 16px 60px}

/* ── Form wrapper exit animation ───────────────────────── */
.form-wrapper{transition:opacity .5s ease,transform .5s ease}
.form-wrapper.is-exiting{opacity:0;transform:translateY(-70px) scale(.96);pointer-events:none}

/* ── Header ────────────────────────────────────────────── */
.site-header{text-align:center;padding:44px 0 28px}
.cupid-icon{font-size:3.5rem;display:block;margin-bottom:6px;
  animation:cupidFloat 3s ease-in-out infinite;
  filter:drop-shadow(0 0 18px rgba(255,107,157,.7))}
@keyframes cupidFloat{0%,100%{transform:translateY(0) rotate(-5deg)}50%{transform:translateY(-12px) rotate(5deg)}}
.logo-text{
  font-family:'Dancing Script',cursive;
  font-size:clamp(3.5rem,10vw,6.5rem);font-weight:700;line-height:1;
  background:linear-gradient(135deg,var(--pink) 0%,#c678dd 40%,var(--blue) 70%,var(--pink-light) 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  animation:logoGlow 3s ease-in-out infinite;
}
@keyframes logoGlow{0%,100%{filter:drop-shadow(0 0 20px rgba(255,107,157,.4))}50%{filter:drop-shadow(0 0 45px rgba(74,144,226,.7))}}
.logo-sub{font-size:.8rem;letter-spacing:4px;color:var(--pink-light);text-transform:uppercase;margin-top:4px}

/* ── Card ──────────────────────────────────────────────── */
.card{
  background:var(--glass);
  backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px);
  border:1px solid var(--border);border-radius:22px;padding:32px;margin-bottom:24px;
  box-shadow:0 8px 40px rgba(0,0,0,.4),inset 0 1px 0 rgba(255,255,255,.08);
}
.card-title{font-family:'Dancing Script',cursive;font-size:1.7rem;color:var(--pink-light);margin-bottom:22px;display:flex;align-items:center;gap:10px}
.card-title i{color:var(--pink);font-size:1.3rem}

/* ── Inputs ────────────────────────────────────────────── */
.input-group{margin-bottom:22px}
.inp-label{display:block;font-size:.72rem;font-weight:600;color:var(--pink-light);letter-spacing:2px;text-transform:uppercase;margin-bottom:8px}
.inp-wrap{position:relative;display:flex;align-items:center}
.inp-icon{position:absolute;left:14px;font-size:1rem;color:var(--pink);pointer-events:none}
.name-inp{
  width:100%;padding:14px 50px 14px 42px;
  background:rgba(255,255,255,.07);border:2px solid rgba(255,107,157,.25);
  border-radius:12px;color:#fff;font-size:.98rem;font-family:'Poppins',sans-serif;
  transition:border .25s,background .25s,box-shadow .25s;outline:none;
}
.name-inp:focus{border-color:var(--pink);background:rgba(255,255,255,.11);box-shadow:0 0 0 3px rgba(255,107,157,.18)}
.name-inp::placeholder{color:rgba(255,255,255,.28)}
.name-inp:-webkit-autofill{-webkit-box-shadow:0 0 0 100px #1a0a40 inset;-webkit-text-fill-color:#fff}
.eye-btn{position:absolute;right:13px;background:none;border:none;cursor:pointer;color:rgba(255,255,255,.4);font-size:1rem;transition:color .2s;padding:6px;line-height:1}
.eye-btn:hover,.eye-btn.active{color:var(--pink)}
.name-divider{text-align:center;padding:4px 0 16px;font-size:1.6rem;animation:divPulse 1.5s ease-in-out infinite}
@keyframes divPulse{0%,100%{transform:scale(1)}50%{transform:scale(1.2)}}

/* ── Calculate button ──────────────────────────────────── */
.btn-calc{
  width:100%;padding:16px;
  background:linear-gradient(135deg,var(--pink) 0%,var(--pink-dark) 50%,var(--blue) 100%);
  border:none;border-radius:12px;color:#fff;
  font-size:1rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;
  font-family:'Poppins',sans-serif;cursor:pointer;position:relative;overflow:hidden;
  transition:transform .25s,box-shadow .25s;
}
.btn-calc::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.15),transparent);transition:left .5s}
.btn-calc:hover{transform:translateY(-3px);box-shadow:0 12px 35px rgba(255,107,157,.55)}
.btn-calc:hover::before{left:100%}
.btn-calc:active{transform:translateY(-1px)}
.btn-calc:disabled{opacity:.5;cursor:not-allowed;transform:none}

/* ── Alert ─────────────────────────────────────────────── */
.alert{padding:11px 18px;border-radius:10px;font-size:.88rem;margin-bottom:14px;display:flex;align-items:center;gap:10px}
.alert-err{background:rgba(255,82,82,.15);border:1px solid rgba(255,82,82,.4);color:#ff8a8a}

/* ═══════════════════════════════════════════════════════
   MAGIC / SUSPENSE SCREEN
   ═══════════════════════════════════════════════════════ */
.magic-screen{
  min-height:70vh;display:flex;flex-direction:column;
  align-items:center;justify-content:center;text-align:center;
  padding:40px 20px;
  animation:magicEnter .55s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes magicEnter{from{opacity:0;transform:scale(.85) translateY(30px)}to{opacity:1;transform:none}}

.magic-cupid{font-size:5rem;margin-bottom:16px;display:block;animation:magicCupidSpin 2s ease-in-out infinite}
@keyframes magicCupidSpin{
  0%  {transform:scale(1)   rotate(-8deg);filter:drop-shadow(0 0 20px rgba(255,107,157,.6))}
  50% {transform:scale(1.25) rotate(8deg);filter:drop-shadow(0 0 45px rgba(74,144,226,.9))}
  100%{transform:scale(1)   rotate(-8deg);filter:drop-shadow(0 0 20px rgba(255,107,157,.6))}
}
.magic-title{
  font-family:'Dancing Script',cursive;
  font-size:clamp(1.6rem,5vw,2.4rem);color:var(--pink-light);
  margin-bottom:36px;line-height:1.3;
}

/* Name arena */
.names-arena{display:flex;align-items:center;justify-content:center;gap:18px;margin-bottom:36px;flex-wrap:wrap}
.arena-name-card{
  background:rgba(255,255,255,.07);
  border:2px solid rgba(255,107,157,.4);
  border-radius:16px;padding:16px 28px;
  font-size:clamp(1rem,4vw,1.4rem);font-weight:700;color:#fff;
  min-width:110px;animation:cardGlow 1.8s ease-in-out infinite alternate;
}
.arena-name-card.left{animation-delay:0s}
.arena-name-card.right{animation-delay:.9s}
@keyframes cardGlow{
  from{box-shadow:0 0 22px rgba(255,107,157,.4);border-color:rgba(255,107,157,.5)}
  to  {box-shadow:0 0 40px rgba(74,144,226,.7); border-color:rgba(74,144,226,.8)}
}
.arena-mid{display:flex;flex-direction:column;align-items:center;gap:6px}
.flying-heart{font-size:2rem;animation:heartFly 1.4s ease-in-out infinite}
@keyframes heartFly{
  0%  {transform:translateX(-18px) scale(.8);opacity:.5}
  50% {transform:translateX(0)     scale(1.3);opacity:1}
  100%{transform:translateX(18px)  scale(.8);opacity:.5}
}
.arena-mid-text{font-size:.7rem;letter-spacing:3px;color:var(--text-dim);text-transform:uppercase}

/* Progress bar */
.magic-progress{width:min(260px,80vw);height:5px;background:rgba(255,255,255,.1);border-radius:3px;margin:0 auto 28px;overflow:hidden}
.magic-progress-fill{height:100%;background:linear-gradient(90deg,var(--pink),#c678dd,var(--blue));border-radius:3px;animation:progressGrow 3s linear both}
@keyframes progressGrow{from{width:0}to{width:100%}}

/* Bouncing dots */
.magic-dots{display:flex;justify-content:center;gap:10px;margin-bottom:18px}
.dot{width:13px;height:13px;border-radius:50%;background:var(--pink);animation:dotBounce 1.2s ease-in-out infinite}
.dot:nth-child(2){animation-delay:.2s;background:#c678dd}
.dot:nth-child(3){animation-delay:.4s;background:var(--blue)}
@keyframes dotBounce{0%,80%,100%{transform:translateY(0);opacity:.4}40%{transform:translateY(-18px);opacity:1}}
.magic-sub{font-size:.78rem;letter-spacing:2px;color:var(--text-dim);text-transform:uppercase;animation:textFade 2s ease-in-out infinite}
@keyframes textFade{0%,100%{opacity:.4}50%{opacity:1}}

/* ═══════════════════════════════════════════════════════
   FLAMES ANIMATION BOXES
   ═══════════════════════════════════════════════════════ */
.flames-stage{text-align:center;margin-bottom:10px}
.flames-stage-title{font-size:.72rem;letter-spacing:2px;color:var(--text-dim);text-transform:uppercase;margin-bottom:14px}
.fl-boxes{display:flex;justify-content:center;gap:12px;flex-wrap:wrap}
.fl-box{
  width:52px;height:52px;display:flex;align-items:center;justify-content:center;
  border:2px solid rgba(255,107,157,.4);border-radius:12px;
  font-size:1.35rem;font-weight:700;color:#fff;
  background:rgba(255,255,255,.05);
  transition:all .45s cubic-bezier(.34,1.56,.64,1);
  animation:boxEnter .4s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes boxEnter{from{opacity:0;transform:scale(.5) rotate(-15deg)}to{opacity:1;transform:none}}
.fl-box:nth-child(1){animation-delay:.1s}.fl-box:nth-child(2){animation-delay:.2s}
.fl-box:nth-child(3){animation-delay:.3s}.fl-box:nth-child(4){animation-delay:.4s}
.fl-box:nth-child(5){animation-delay:.5s}.fl-box:nth-child(6){animation-delay:.6s}
.fl-box.eliminated{text-decoration:line-through;color:rgba(255,255,255,.18);border-color:rgba(255,255,255,.08);background:rgba(0,0,0,.2);transform:scale(.85)}
.fl-box.winner{
  background:linear-gradient(135deg,var(--pink),var(--blue));
  border-color:var(--pink);color:#fff;transform:scale(1.25);
  box-shadow:0 0 30px rgba(255,107,157,.8),0 0 60px rgba(74,144,226,.4);
  animation:boxWin .9s ease-in-out infinite;
}
@keyframes boxWin{0%,100%{box-shadow:0 0 30px rgba(255,107,157,.8),0 0 60px rgba(74,144,226,.4)}50%{box-shadow:0 0 55px rgba(255,107,157,1),0 0 90px rgba(74,144,226,.7)}}
.fl-count-note{font-size:.78rem;color:var(--text-dim);margin-top:12px}
.fl-count-note span{color:var(--pink);font-weight:600}

/* ═══════════════════════════════════════════════════════
   RESULT CARD — dramatic reveal
   ═══════════════════════════════════════════════════════ */
.result-card{
  text-align:center;padding:40px 24px;
  animation:resultReveal .9s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes resultReveal{
  0%  {opacity:0;transform:scale(.2) rotate(-15deg)}
  60% {transform:scale(1.12) rotate(2deg)}
  100%{opacity:1;transform:scale(1)   rotate(0deg)}
}
.result-emoji{font-size:3.8rem;display:block;margin-bottom:12px;animation:bounce 1.2s ease-in-out infinite}
@keyframes bounce{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-14px) scale(1.1)}}
.result-letter{
  font-family:'Dancing Script',cursive;
  font-size:clamp(4rem,16vw,8rem);font-weight:700;line-height:1;
  background:linear-gradient(135deg,var(--pink),var(--pink-dark),var(--blue));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  margin-bottom:10px;display:block;animation:letterPulse 1.8s ease-in-out infinite;
}
@keyframes letterPulse{0%,100%{filter:drop-shadow(0 0 20px rgba(255,107,157,.5))}50%{filter:drop-shadow(0 0 50px rgba(74,144,226,.8))}}
.result-meaning{font-size:1.5rem;font-weight:600;letter-spacing:5px;text-transform:uppercase;color:var(--pink-light);margin-bottom:12px}
.result-names{font-size:.92rem;color:var(--text-dim);font-style:italic}
.result-names strong{color:var(--text);font-style:normal}
.result-caption{font-size:.82rem;display:inline-block;margin-top:6px;color:var(--text-dim)}

/* Burst hearts on result */
.burst-heart{position:absolute;pointer-events:none;font-size:1.4rem;animation:burstFly 1.5s ease-out both}
@keyframes burstFly{0%{opacity:1;transform:translate(0,0) scale(1)}100%{opacity:0;transform:translate(var(--tx),var(--ty)) scale(.3)}}

/* Try Again button */
.btn-try-again{
  display:inline-flex;align-items:center;gap:8px;
  margin-top:24px;padding:12px 28px;
  background:rgba(255,255,255,.08);
  border:2px solid rgba(255,107,157,.4);
  border-radius:12px;color:var(--pink-light);
  font-family:'Poppins',sans-serif;font-size:.9rem;font-weight:500;
  cursor:pointer;transition:all .25s;letter-spacing:1px;
}
.btn-try-again:hover{background:rgba(255,107,157,.2);border-color:var(--pink);color:#fff;transform:translateY(-2px)}


/* ── Utilities ──────────────────────────────────────────── */
.fade-in{animation:fadeIn .5s ease both}
@keyframes fadeIn{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}
.shake{animation:shake .4s ease}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-8px)}40%{transform:translateX(8px)}60%{transform:translateX(-6px)}80%{transform:translateX(6px)}}

/* ── Responsive ─────────────────────────────────────────── */
@media(max-width:540px){
  .card{padding:22px 16px}
  .fl-box{width:42px;height:42px;font-size:1.1rem;border-radius:9px}
  .fl-boxes{gap:8px}
  .result-meaning{font-size:1.1rem;letter-spacing:3px}
  .names-arena{gap:10px}
  .arena-name-card{padding:12px 18px;font-size:1rem;min-width:80px}
}
</style>
</head>

<body ng-controller="FlamesCtrl" ng-cloak>

<!-- ── DevTools overlay ──────────────────────────────────── -->
<div id="_dtw" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
  background:rgba(8,8,30,.98);z-index:9999;align-items:center;justify-content:center;
  flex-direction:column;text-align:center;font-family:'Poppins',sans-serif;">
  <div style="font-size:5rem;margin-bottom:16px;filter:drop-shadow(0 0 22px #ff6b9d)">&#x1F6AB;</div>
  <h2 style="color:#ff6b9d;font-size:1.8rem;margin-bottom:10px">Developer Tools Detected</h2>
  <p style="color:rgba(255,255,255,.5);font-size:.9rem">Please close developer tools to continue using FLAMES.</p>
</div>

<!-- ── Floating hearts background ───────────────────────── -->
<div class="hearts-bg" aria-hidden="true">
  <div class="hrt">&#x1F497;</div><div class="hrt">&#x1F495;</div>
  <div class="hrt">&#x2764;&#xFE0F;</div><div class="hrt">&#x1F496;</div>
  <div class="hrt">&#x1F49D;</div><div class="hrt">&#x1F498;</div>
  <div class="hrt">&#x1F497;</div><div class="hrt">&#x1F495;</div>
  <div class="hrt">&#x2665;</div><div class="hrt">&#x1F496;</div>
  <div class="hrt">&#x1F49D;</div><div class="hrt">&#x1F498;</div>
  <div class="hrt">&#x2764;&#xFE0F;</div><div class="hrt">&#x1F495;</div>
  <div class="hrt">&#x1F497;</div>
</div>

<div class="page-wrap">

  <!-- ════════════════════════════════════════
       PHASE: FORM  (+ exit animation)
       ════════════════════════════════════════ -->
  <div class="form-wrapper"
       ng-if="phase === 'form' || phase === 'exiting'"
       ng-class="{'is-exiting': phase === 'exiting'}">

    <!-- Header -->
    <header class="site-header">
      <span class="cupid-icon" aria-hidden="true">&#x1F498;</span>
      <h1 class="logo-text">FLAMES</h1>
      <p class="logo-sub">Cupid&apos;s Love Calculator</p>
    </header>

    <!-- Error alert -->
    <div class="alert alert-err shake" ng-if="errorMsg">
      <i class="fa-solid fa-circle-exclamation"></i> {{errorMsg}}
    </div>

    <!-- Input card -->
    <div class="card">
      <h2 class="card-title"><i class="fa-solid fa-wand-sparkles"></i> Enter the Names</h2>

      <!-- Name 1 -->
      <div class="input-group">
        <label class="inp-label">
          <i class="fa-solid fa-user" style="margin-right:5px;color:var(--blue)"></i>Your Name
        </label>
        <div class="inp-wrap">
          <i class="fa-solid fa-heart inp-icon"></i>
          <input ng-if="!hideName1" type="text"     class="name-inp" ng-model="form.name1" placeholder="Enter your name..."      maxlength="80" autocomplete="off">
          <input ng-if="hideName1"  type="password" class="name-inp" ng-model="form.name1" placeholder="Name is hidden..."       maxlength="80" autocomplete="off">
          <button type="button" class="eye-btn" ng-class="{active:hideName1}" ng-click="toggleHide(1)" title="{{hideName1?'Show':'Hide'}} name">
            <i class="fa-solid" ng-class="hideName1?'fa-eye-slash':'fa-eye'"></i>
          </button>
        </div>
      </div>

      <!-- Cupid divider -->
      <div class="name-divider" aria-hidden="true">&#x1F498;</div>

      <!-- Name 2 -->
      <div class="input-group">
        <label class="inp-label">
          <i class="fa-solid fa-user" style="margin-right:5px;color:var(--pink)"></i>Partner&apos;s Name
        </label>
        <div class="inp-wrap">
          <i class="fa-solid fa-heart inp-icon" style="color:var(--blue)"></i>
          <input ng-if="!hideName2" type="text"     class="name-inp" ng-model="form.name2" placeholder="Enter partner's name..."  maxlength="80" autocomplete="off">
          <input ng-if="hideName2"  type="password" class="name-inp" ng-model="form.name2" placeholder="Name is hidden..."        maxlength="80" autocomplete="off">
          <button type="button" class="eye-btn" ng-class="{active:hideName2}" ng-click="toggleHide(2)" title="{{hideName2?'Show':'Hide'}} name">
            <i class="fa-solid" ng-class="hideName2?'fa-eye-slash':'fa-eye'"></i>
          </button>
        </div>
      </div>

      <!-- Calculate button -->
      <button type="button" class="btn-calc"
              ng-click="calculate()"
              ng-disabled="!form.name1.trim() || !form.name2.trim()">
        <i class="fa-solid fa-bolt"></i>&nbsp; Calculate FLAMES
      </button>
    </div>
  </div><!-- /form-wrapper -->


  <!-- ════════════════════════════════════════
       PHASE: MAGIC — suspense screen
       ════════════════════════════════════════ -->
  <div class="magic-screen" ng-if="phase === 'magic'">

    <span class="magic-cupid" aria-hidden="true">&#x1F498;</span>
    <h2 class="magic-title">Cupid is Working His Magic&hellip;</h2>

    <!-- Two name cards with flying heart -->
    <div class="names-arena">
      <div class="arena-name-card left">{{n1Display}}</div>

      <div class="arena-mid">
        <span class="flying-heart" aria-hidden="true">&#x1F495;</span>
        <span class="arena-mid-text">vs</span>
      </div>

      <div class="arena-name-card right">{{n2Display}}</div>
    </div>

    <!-- Progress bar (3 s = magic screen duration) -->
    <div class="magic-progress">
      <div class="magic-progress-fill"></div>
    </div>

    <!-- Bouncing dots -->
    <div class="magic-dots">
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>

    <p class="magic-sub">Your destiny is being revealed&hellip;</p>
  </div>


  <!-- ════════════════════════════════════════
       PHASE: FLAMES animation
       ════════════════════════════════════════ -->
  <div ng-if="phase === 'flames' || phase === 'result'">

    <div class="card fade-in" ng-if="flamesState.length">
      <div class="flames-stage">
        <p class="flames-stage-title">
          <i class="fa-solid fa-fire" style="color:var(--pink)"></i>
          &nbsp;Eliminating Letters&hellip;
        </p>
        <div class="fl-boxes">
          <div class="fl-box" ng-class="box.state"
               ng-repeat="box in flamesState track by box.letter">{{box.letter}}</div>
        </div>
        <p class="fl-count-note" ng-if="letterCount">
          Remaining letter count: <span>{{letterCount}}</span>
        </p>
      </div>
    </div>

    <!-- ═══ RESULT ═══ -->
    <div class="card result-card" ng-if="phase === 'result'">
      <span class="result-emoji" aria-hidden="true">{{resultEmoji}}</span>
      <span class="result-letter">{{result}}</span>
      <p class="result-meaning">{{resultText}}</p>
      <p class="result-names">
        <strong>{{n1Display}}</strong>
        <span style="color:var(--pink);margin:0 8px">&amp;</span>
        <strong>{{n2Display}}</strong>
        <br>
        <span class="result-caption">{{resultCaption}}</span>
      </p>
      <br>
      <button type="button" class="btn-try-again" ng-click="tryAgain()">
        <i class="fa-solid fa-rotate-left"></i> Try Again
      </button>
    </div>


  </div><!-- /flames+result -->

</div><!-- /page-wrap -->


<!-- ════════════════════════════════════════════════════════
     ANGULARJS APP
     ════════════════════════════════════════════════════════ -->
<script>
angular.module('flamesApp', [])
.controller('FlamesCtrl', ['$scope', '$http', '$timeout', function($scope, $http, $timeout) {

  /* ── State ──────────────────────────────────── */
  $scope.phase       = 'form';           // form | exiting | magic | flames | result
  $scope.form        = { name1:'', name2:'' };
  $scope.hideName1   = false;
  $scope.hideName2   = false;
  $scope.n1Display   = '';
  $scope.n2Display   = '';
  $scope.result      = null;
  $scope.resultText  = '';
  $scope.resultEmoji = '';
  $scope.resultCaption = '';
  $scope.flamesState = [];
  $scope.letterCount = 0;
  $scope.errorMsg    = '';

  /* ── Meanings ───────────────────────────────── */
  $scope.meanings = {
    F:{ text:'Friends',   emoji:'👫', caption:'You two make great friends!' },
    L:{ text:'Love',      emoji:'❤️', caption:'Love is in the air!' },
    A:{ text:'Affection', emoji:'🥰', caption:'Deep affection between you two!' },
    M:{ text:'Marriage',  emoji:'💍', caption:'Wedding bells are ringing!' },
    E:{ text:'Enemies',   emoji:'😡', caption:'Careful — sparks may fly!' },
    S:{ text:'Siblings',  emoji:'👨‍👧', caption:'Like brothers and sisters!' }
  };

  /* ── Toggles ────────────────────────────────── */
  $scope.toggleHide = function(n){
    if(n===1) $scope.hideName1=!$scope.hideName1;
    else      $scope.hideName2=!$scope.hideName2;
  };

  /* ── FLAMES algorithm ───────────────────────── */
  function calcFlames(n1, n2){
    var a=n1.toLowerCase().replace(/\s+/g,'').split('');
    var b=n2.toLowerCase().replace(/\s+/g,'').split('');
    for(var i=0;i<a.length;i++)
      for(var j=0;j<b.length;j++)
        if(a[i]!==null&&b[j]!==null&&a[i]===b[j]){a[i]=null;b[j]=null;break;}
    var count=0;
    a.forEach(function(c){if(c!==null)count++;});
    b.forEach(function(c){if(c!==null)count++;});
    if(count===0)count=1;
    var letters=['F','L','A','M','E','S'],idx=0,elim=[];
    while(letters.length>1){
      idx=(idx+count-1)%letters.length;
      elim.push(letters[idx]);
      letters.splice(idx,1);
      if(idx>=letters.length)idx=0;
    }
    return{winner:letters[0],elimOrder:elim,count:count};
  }

  /* ── Animate FLAMES boxes ───────────────────── */
  function animateBoxes(elimOrder, winner){
    $scope.flamesState=['F','L','A','M','E','S'].map(function(l){return{letter:l,state:'active'};});
    var step=480;
    elimOrder.forEach(function(letter,i){
      $timeout(function(){
        var b=$scope.flamesState.find(function(x){return x.letter===letter;});
        if(b) b.state='eliminated';
      }, step*(i+1));
    });
    $timeout(function(){
      var b=$scope.flamesState.find(function(x){return x.letter===winner;});
      if(b) b.state='winner';
      $timeout(function(){showResult(winner);}, 600);
    }, step*(elimOrder.length+1));
  }

  /* ── Show result ────────────────────────────── */
  function showResult(letter){
    var m=$scope.meanings[letter];
    $scope.result        = letter;
    $scope.resultText    = m.text;
    $scope.resultEmoji   = m.emoji;
    $scope.resultCaption = m.caption;
    $scope.phase         = 'result';
  }

  /* ── Main calculate ─────────────────────────── */
  $scope.calculate = function(){
    var n1=($scope.form.name1||'').trim();
    var n2=($scope.form.name2||'').trim();
    if(!n1||!n2){
      $scope.errorMsg='Please enter both names!';
      $timeout(function(){$scope.errorMsg='';},3000);
      return;
    }

    $scope.errorMsg  = '';
    $scope.n1Display = n1;
    $scope.n2Display = n2;

    var calc=calcFlames(n1,n2);
    $scope.letterCount=calc.count;

    // Step 1 — slide form out
    $scope.phase='exiting';

    $timeout(function(){
      // Step 2 — magic suspense screen (3 s)
      $scope.phase='magic';

      $timeout(function(){
        // Step 3 — FLAMES elimination animation
        $scope.phase='flames';
        animateBoxes(calc.elimOrder, calc.winner);

        // Save to DB (background — no await)
        var m=$scope.meanings[calc.winner];
        $http.post('api.php?action=save',{
          name1:n1, name2:n2,
          result:calc.winner, result_text:m.text, count:calc.count
        });

      }, 3000); // magic duration
    }, 480);    // form exit duration
  };

  /* ── Try Again ──────────────────────────────── */
  $scope.tryAgain = function(){
    $scope.phase        = 'form';
    $scope.result       = null;
    $scope.flamesState  = [];
    $scope.letterCount  = 0;
    $scope.form.name1   = '';
    $scope.form.name2   = '';
    $scope.hideName1    = false;
    $scope.hideName2    = false;
  };


}]);
</script>
</body>
</html>
