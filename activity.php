<?php
session_start();
// accept either session key used across your files
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest');
// Uncomment to force-login
// if (!isset($_SESSION['user_name']) && !isset($_SESSION['username'])) { header("Location: login.html"); exit(); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Activity — Breathing Exercise — Care Companion</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

<style>
/* ---------- Base ---------- */
*{box-sizing:border-box}
html,body{height:100%;margin:0}
body{
  font-family:"Poppins",sans-serif;
  background:#0a0a0a;
  color:#fff;
}

/* ---------- Header ---------- */
.header{
  padding:22px 40px;
  display:flex;
  flex-wrap:wrap;
  justify-content:space-between;
  align-items:center;
  gap:16px;
  border-bottom:1px solid #222;
}
.header h2{
  margin:0;
  color:#ff00ff;
  font-weight:800;
  font-size:clamp(1.35rem,1.05rem + 2.2vw,2rem);
  text-shadow:0 0 10px #ff00ff,0 0 20px #00ffff,0 0 28px #ff00ff;
  animation:glow 2s infinite alternate;
}
@keyframes glow{
  0%{text-shadow:0 0 5px #ff00ff,0 0 10px #00ffff}
  50%{text-shadow:0 0 15px #ff00ff,0 0 30px #00ffff}
  100%{text-shadow:0 0 25px #ff00ff,0 0 50px #00ffff}
}
.quote-box{
  background:rgba(30,30,30,0.92);
  padding:18px 20px;
  border-radius:14px;
  box-shadow:inset 0 0 12px rgba(0,255,224,0.3);
  text-align:center;
  font-size:clamp(1rem,0.9rem + 0.6vw,1.25rem);
  cursor:pointer;
  transition:transform .18s ease,box-shadow .18s ease;
}
.quote-box:hover{ transform:scale(1.02); box-shadow:0 0 32px #00ffff,0 0 56px #ff00ff; }

/* ---------- Main ---------- */
.main {
  width:100%;
  max-width:900px;
  margin:40px auto;
  padding:0 16px;
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  gap:30px;
}

/* ---------- Start button ---------- */
.start-btn{
  border:none;
  cursor:pointer;
  padding:16px 28px;
  border-radius:999px;
  font-weight:700;
  font-size:1.05rem;
  color:#fff;
  background:rgba(25,25,25,0.95);
  box-shadow:0 0 18px #ff00ff, 0 0 30px #00ffff;
  transition:transform .18s ease,box-shadow .18s ease;
}
.start-btn:hover{ transform:translateY(-6px); box-shadow:0 0 28px #ff00ff,0 0 46px #00ffff; }
.start-btn.active{ background:rgba(50,50,50,0.95); }

/* ---------- Breathing circle ---------- */
.breath-area{
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:20px;
  margin-top:20px;
}
.breath-circle{
  width:clamp(180px,40vw,350px);
  height:clamp(180px,40vw,350px);
  border-radius:50%;
  background:radial-gradient(circle at 35% 30%, rgba(0,255,255,0.15), rgba(255,0,255,0.08) 50%, rgba(0,0,0,0.05) 100%);
  display:flex;
  align-items:center;
  justify-content:center;
  box-shadow:0 0 40px #00ffff,0 0 70px #ff00ff,0 0 100px rgba(0,255,255,0.6);
  transform:scale(1);
  transition:box-shadow .2s ease;
}
.breath-circle.breathing{
  animation: breathe 4s ease-in-out infinite;
}
@keyframes breathe {
  0%{transform:scale(0.85); box-shadow:0 0 30px #00ffff,0 0 50px #ff00ff;}
  50%{transform:scale(1.45); box-shadow:0 0 70px #ff00ff,0 0 110px #00ffff;}
  100%{transform:scale(0.85); box-shadow:0 0 30px #00ffff,0 0 50px #ff00ff;}
}
.breath-label{
  font-size:clamp(1rem,2.4vw,1.6rem);
  font-weight:800;
  color:#00ffcc;
  text-shadow:0 0 10px #00ffff,0 0 20px #ff00ff;
}

/* ---------- Logout ---------- */
.logout-btn{
  display:block;
  width:220px;
  padding:14px;
  margin:40px auto 60px;
  background:rgba(25,25,25,0.95);
  border-radius:14px;
  color:#fff;
  text-decoration:none;
  text-align:center;
  font-weight:600;
  box-shadow:0 0 18px #ff00ff,0 0 30px #00ffff;
  transition:transform .18s ease,box-shadow .18s ease;
}
.logout-btn:hover{ transform:translateY(-6px); box-shadow:0 0 28px #ff00ff,0 0 46px #00ffff; }

/* ---------- Responsive ---------- */
@media(max-width:480px){
  .header{ flex-direction:column; text-align:center; }
  .quote-box{ width:100%; margin-top:10px; }
}
</style>
</head>
<body>
  <div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
    <div class="quote-box" id="dailyQuote">Click for Daily Inspiration 🌟</div>
  </div>

  <main class="main">
    <button id="startBtn" class="start-btn">Start the Breathing Exercise</button>
    <div class="breath-area">
      <div id="breathCircle" class="breath-circle"></div>
      <div id="breathLabel" class="breath-label"></div>
    </div>
    <a class="logout-btn" href="dashboard/logout.php">Logout</a>
  </main>

<script>
/* --- Quotes --- */
const quoteBox = document.getElementById('dailyQuote');
const quotes = [
  "Breathe deeply — the present moment is here for you. 🌿",
  "A calm breath can change the course of a day. 🌟",
  "Inhale peace, exhale tension. 💫",
  "Slow breaths, steady heart — big calm. 🌈",
  "One breath at a time. 🕊️",
  "Breathe in strength, breathe out doubt. 💪"
];
quoteBox.onclick = () => {
  let current = quoteBox.innerText;
  let next = current;
  while(next === current){
    next = quotes[Math.floor(Math.random()*quotes.length)];
  }
  quoteBox.innerText = next;
};

/* --- Breathing exercise --- */
const startBtn = document.getElementById('startBtn');
const breathCircle = document.getElementById('breathCircle');
const breathLabel = document.getElementById('breathLabel');
let breathing = false;
let phase = "Inhale";
let timer;

startBtn.onclick = () => {
  if(!breathing){
    breathing = true;
    startBtn.innerText = "Stop Exercise";
    startBtn.classList.add("active");
    breathCircle.classList.add("breathing");
    breathLabel.innerText = "Inhale";
    phase = "Inhale";
    timer = setInterval(()=>{
      phase = (phase === "Inhale") ? "Exhale" : "Inhale";
      breathLabel.innerText = phase;
    },2000); // switch text mid-cycle
  } else {
    breathing = false;
    startBtn.innerText = "Start the Breathing Exercise";
    startBtn.classList.remove("active");
    breathCircle.classList.remove("breathing");
    breathLabel.innerText = "";
    clearInterval(timer);
  }
};
</script>
</body>
</html>
