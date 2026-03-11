<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Care Companion</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    /* --- Reset & page base --- */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; }
    body {
        font-family: 'Poppins', sans-serif;
        background: #0a0a0a;
        color: #ffffff;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        overflow-x: hidden; /* prevent horizontal scroll */
        -webkit-text-size-adjust: 100%;
    }

    /* --- Header --- */
    .header {
        padding: 22px 40px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        border-bottom: 1px solid #222;
    }

    .header h2 {
        margin: 0;
        color: #ff00ff;
        font-weight: 800;
        font-size: clamp(1.35rem, 1.05rem + 2.2vw, 2rem);
        text-shadow: 0 0 10px #ff00ff, 0 0 20px #00ffff, 0 0 28px #ff00ff;
        animation: glow 2s infinite alternate;
        flex: 1 1 45%;
        min-width: 0;
        text-align: left;
    }
    @keyframes glow {
        0% { text-shadow: 0 0 5px #ff00ff, 0 0 10px #00ffff; }
        50% { text-shadow: 0 0 15px #ff00ff, 0 0 30px #00ffff; }
        100% { text-shadow: 0 0 25px #ff00ff, 0 0 50px #00ffff; }
    }

    /* --- Daily quote in header --- */
    .quote-box {
        background: rgba(30,30,30,0.92);
        padding: 18px 20px;
        border-radius: 14px;
        box-shadow:inset 0 0 12px rgba(0, 255, 224, 0.3);
        text-align: center;
        font-size: clamp(1rem, 0.9rem + 0.6vw, 1.25rem);
        min-height: 60px;
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        flex: 0 1 48%;
        max-width: 600px;
    }
    .quote-box:hover { transform: scale(1.02); box-shadow: 0 0 32px #00ffff, 0 0 56px #ff00ff; }

    /* --- Features grid --- */
    .features-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        justify-items: stretch;
        align-items: start;
        margin: 26px auto 40px auto;
        padding: 0 20px;
        max-width: 1200px;
        width: 100%;
    }

    /* --- Feature card --- */
    .feature-card {
        position: relative;
        overflow: hidden;
        background: rgba(25,25,25,0.95);
        padding: 20px;
        border-radius: 14px;
        color: #fff;
        text-decoration: none;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        box-shadow: inset 0 0 12px rgba(0, 255, 224, 0.3);
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .feature-card::before{
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 14px;
        pointer-events: none;
        box-shadow: 0 0 28px rgba(255,0,255,0.06), 0 0 44px rgba(0,255,255,0.03) inset;
        mix-blend-mode: screen;
    }
    .feature-card::after {
        content: "";
        position: absolute;
        top: -120%;
        left: -40%;
        width: 60%;
        height: 260%;
        transform: rotate(25deg);
        background: linear-gradient(120deg, rgba(255,255,255,0.00) 0%, rgba(255,255,255,0.06) 45%, rgba(255,255,255,0.12) 50%, rgba(255,255,255,0.06) 55%, rgba(255,255,255,0.00) 100%);
        filter: blur(10px);
        opacity: 0.25;
        pointer-events: none;
        animation: shine 4.5s linear infinite;
    }
    @keyframes shine {
        0% { transform: translateX(-120%) rotate(25deg); }
        100% { transform: translateX(220%) rotate(25deg); }
    }

    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff;
    }

    .feature-card h3 { margin: 0 0 10px 0; font-size: 1.12rem; }
    .feature-card p { margin: 0; color: #d0d0d0; line-height: 1.45; font-size: 0.95rem; }

    /* --- Logout button --- */
    .logout-btn {
        display: block;
        width: 220px;
        max-width: 80%;
        padding: 14px;
        margin: 10px auto 60px auto;
        background: rgba(25,25,25,0.95);
        border-radius: 14px;
        color: #fff;
        text-decoration: none;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 0 18px #ff00ff, 0 0 30px #00ffff;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .logout-btn:hover { 
        transform: scale(1.03);
        transform: translateY(-6px);
        box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff; 
    }

    /* Responsive rules */
    @media (min-width: 1025px) {
        .features-container { grid-template-columns: repeat(3, 1fr); }
        .feature-card { min-height: 130px; }
    }

    @media (max-width: 1024px) and (min-width: 481px) {
        .header { padding: 18px 26px; }
        .header h2 { font-size: clamp(1.35rem, 1rem + 2.0vw, 1.8rem); text-align: left; }
        .quote-box { font-size: 1.05rem; padding: 16px; min-height: 58px; }

        .features-container {
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
            gap: 24px;
            margin:40px auto 60px auto;
            padding: 0 20px;
            width:100%;
            min-height:calc(100vh-200px);
            align-items:stretch;
        }
        .feature-card { min-width: 200px; padding: 22px; }
    }

    @media (max-width: 480px) {
        .header {
            padding: 14px 12px;
            justify-content: center;
            text-align: center;
        }
        .header h2 {
            font-size: 1.4rem;
            text-align: center;
            width: 100%;
        }
        .quote-box {
            flex: 1 1 100%;
            width: 100%;
            max-width: none;
            font-size: 1rem;
            padding: 12px;
            margin-top: 6px;
        }

        .features-container {
            grid-template-columns: 1fr;
            gap: 16px;
            padding: 0 12px;
            margin-top: 20px;  /* spacing for mobile too */
        }

        .feature-card {
            max-width: 100%;
            min-width: 0;
            flex: none;
        }
    }
</style>
</head>
<body>
    <div class="header">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
        <div class="quote-box" id="dailyQuote" onclick="showQuote()">Click for Daily Motivation 🌟</div>
    </div>

    <div class="features-container">
        <a href="Meditation.php" class="feature-card">
            <h3>🧘 Meditation</h3>
            <p>Calm your mind through daily meditation exercises. Learn techniques to reduce stress and find inner peace. Perfect for 5–10 minute daily sessions. 🌿</p>
        </a>

        <a href="diet.php" class="feature-card">
            <h3>🥗 Diet Plan</h3>
            <p>Personalized nutrition suggestions to boost energy and aid healing. Nutritious meal ideas tailored for recovery. Boost immunity with balanced diet suggestions. 🍎🥑</p>
        </a>

        <a href="hope.php" class="feature-card">
            <h3>🌈 Path of Hope</h3>
            <p>Read inspiring, motivational stories that bring courage and positivity. Uplifting survivor journeys to remind you you’re not alone. 💖</p>
        </a>

        <a href="gratitude.php" class="feature-card">
            <h3>🙏 Gratitude Notes</h3>
            <p>A safe place to write daily reflections, gratitude, and personal thoughts. Capture small wins and celebrate the little joys of life. ✨</p>
        </a>

        <a href="activity.php" class="feature-card">
            <h3>🌟 Activity</h3>
            <p>Simple breathing exercises and light activities to reduce stress and refresh the mind. Gentle movements to stay active and positive. 💪</p>
        </a>

        <a href="Health Care.php" class="feature-card">
            <h3>💊 Health Care</h3>
            <p>Trusted care tips and medical guidance to support daily wellbeing.Practical tips for managing health every day.Easy-to-follow care advice .🌈</p>
        </a>
    </div>

    <a href="dashboard/logout.php" class="logout-btn">Logout</a>

<script>
const quotes = [
    "Believe in yourself and all that you are. 🌟",
    "Every day may not be good, but there is something good in every day. 💖",
    "Keep going. Your future self will thank you. ✨",
    "Tough times never last, but tough people do. 💪",
    "You are stronger than you think. 🌈",
    "Small steps every day lead to big changes. 🐾",
    "Happiness is a choice, choose wisely. 😊",
    "Do what you can, with what you have. 🌿",
    "The best time for new beginnings is now. ⏳",
    "Positive mind. Positive vibes. Positive life. 🌸",
    "Success is the sum of small efforts repeated daily. 🔑",
    "Believe in miracles and make them happen. ✨",
    "Your only limit is your mind. 🧠",
    "Dream it. Wish it. Do it. 💫",
    "Focus on the good and the good gets better. 🌞",
    "Stay patient and trust your journey. 🚀",
    "Do something today that your future self will thank you for. 🕊️",
    "Turn your wounds into wisdom. 🌹",
    "You are capable of amazing things. 🌟",
    "Keep your face always toward the sunshine. 🌻"
];

function showQuote() {
    const index = Math.floor(Math.random() * quotes.length);
    document.getElementById('dailyQuote').innerText = quotes[index];
}
</script>
</body>
</html>

