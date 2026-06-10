<?php
session_save_path('../sessions');
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Bienvenue — A&C Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family:'Inter',sans-serif;
  background:#1a1208;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-direction:column;
  gap:0;
  overflow:hidden;
}

/* BG */
body::before{
  content:'';
  position:fixed;inset:0;
  background:
    radial-gradient(ellipse 60% 40% at 30% 40%, rgba(200,169,110,.08) 0%, transparent 60%),
    radial-gradient(ellipse 40% 30% at 70% 60%, rgba(160,120,64,.06) 0%, transparent 50%);
  pointer-events:none;
}

.container{
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:32px;
  position:relative;z-index:1;
}

/* LOGO */
.logo-wrap{
  animation:fadeDown .8s cubic-bezier(.16,1,.3,1) .1s both;
}
.logo-wrap img{
  height:90px;
  filter:brightness(0) invert(1);
  opacity:.9;
}

/* WELCOME TEXT */
.welcome-text{
  text-align:center;
  animation:fadeDown .8s cubic-bezier(.16,1,.3,1) .3s both;
}
.welcome-text h1{
  font-family:'Playfair Display',serif;
  font-size:2.6rem;
  font-weight:700;
  color:#f5efe6;
  margin-bottom:8px;
}
.welcome-text h1 span{
  background:linear-gradient(135deg,#c8a96e,#e8c87a);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
}
.welcome-text p{
  font-size:.9rem;
  color:rgba(245,239,230,.4);
  letter-spacing:.5px;
}

/* PROGRESS */
.progress-wrap{
  width:320px;
  animation:fadeDown .8s cubic-bezier(.16,1,.3,1) .5s both;
}
.progress-label{
  display:flex;
  justify-content:space-between;
  margin-bottom:10px;
  font-size:.75rem;
  color:rgba(245,239,230,.35);
  letter-spacing:.5px;
}
.progress-bar{
  height:2px;
  background:rgba(255,255,255,.08);
  border-radius:2px;
  overflow:hidden;
}
.progress-fill{
  height:100%;
  background:linear-gradient(90deg,#c8a96e,#e8c87a);
  border-radius:2px;
  animation:fill 2.5s cubic-bezier(.4,0,.2,1) .8s forwards;
  width:0;
}
@keyframes fill{to{width:100%}}

/* DOTS */
.dots{
  display:flex;gap:8px;
  animation:fadeDown .8s .7s both;
}
.dot{
  width:6px;height:6px;
  border-radius:50%;
  background:rgba(200,169,110,.3);
  animation:dotPulse 1.4s ease-in-out infinite;
}
.dot:nth-child(2){animation-delay:.2s}
.dot:nth-child(3){animation-delay:.4s}
@keyframes dotPulse{0%,100%{opacity:.3;transform:scale(1)}50%{opacity:1;transform:scale(1.3);background:rgba(200,169,110,.8)}}

/* REDIRECT TEXT */
.redirect-text{
  font-size:.72rem;
  color:rgba(245,239,230,.25);
  letter-spacing:.3px;
  animation:fadeDown .8s .9s both;
}

@keyframes fadeDown{from{opacity:0;transform:translateY(-16px)}to{opacity:1;transform:translateY(0)}}

/* PAGE EXIT */
body.exit{animation:pageExit .5s ease forwards}
@keyframes pageExit{to{opacity:0;transform:scale(1.02)}}
</style>
</head>
<body>

<div class="container">
  <div class="logo-wrap">
    <img src="../images/logo.png" alt="A&C Academy"/>
  </div>

  <div class="welcome-text">
    <h1>Bienvenue, <span><?= htmlspecialchars($_SESSION['admin']) ?></span></h1>
    <p>Chargement de votre espace administrateur...</p>
  </div>

  <div class="progress-wrap">
    <div class="progress-label">
      <span>Initialisation</span>
      <span id="pct">0%</span>
    </div>
    <div class="progress-bar">
      <div class="progress-fill" id="pfill"></div>
    </div>
  </div>

  <div class="dots">
    <div class="dot"></div>
    <div class="dot"></div>
    <div class="dot"></div>
  </div>

  <div class="redirect-text">Vous serez redirigé automatiquement</div>
</div>

<script>
// Counter animation
let p=0;
const pct=document.getElementById('pct');
const iv=setInterval(()=>{
  p+=Math.random()*4+1;
  if(p>100)p=100;
  pct.textContent=Math.round(p)+'%';
  if(p>=100){clearInterval(iv);setTimeout(go,400);}
},80);

function go(){
  document.body.classList.add('exit');
  setTimeout(()=>window.location.href='dashboard.php',500);
}
</script>
</body>
</html>