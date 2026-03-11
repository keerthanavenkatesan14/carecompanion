<?php
session_start();
// keep the same session checks/variables as your dashboard.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Meditation - Care Companion</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    /* Reuse dashboard look & feel */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; }
    body {
        font-family: 'Poppins', sans-serif;
        background: #0a0a0a;
        color: #ffffff;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
        line-height: 1.45;
    }

    /* Header (same as dashboard) */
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

    /* Quote box (same place & style) */
    .quote-box {
        background: rgba(30,30,30,0.92);
        padding: 18px 20px;
        border-radius: 14px;
        box-shadow: inset 0 0 12px rgba(0,255,224,0.3);
        text-align: center;
        font-size: clamp(1rem, 0.9rem + 0.6vw, 1.25rem);
        min-height: 60px;
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        flex: 0 1 48%;
        max-width: 600px;
    }
    .quote-box:hover { transform: scale(1.02); box-shadow: 0 0 32px #00ffff, 0 0 56px #ff00ff; }

    /* Container for all content */
    .main {
        width: 94%;
        max-width: 1200px;
        margin: 26px auto 40px auto;
        padding: 0 16px;
    }

    /* Notice about medical advice */
    .note {
        background: rgba(255,255,255,0.03);
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 18px;
        color: #d8d8d8;
        font-size: 0.95rem;
        border: 1px solid rgba(255,255,255,0.03);
    }

    /* Features grid: 3 columns like dashboard */
    .features-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        justify-items: stretch;
        align-items: start;
    }

    /* Feature card (reusing same glow & shine) */
    .feature-card {
        position: relative;
        overflow: hidden;
        background: rgba(25,25,25,0.95);
        padding: 18px;
        border-radius: 14px;
        color: #fff;
        text-decoration: none;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        box-shadow: inset 0 0 12px rgba(0,255,224,0.3);
        min-height: 320px;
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
    @keyframes shine { 0% { transform: translateX(-120%) rotate(25deg);} 100% { transform: translateX(220%) rotate(25deg);} }
    .feature-card:hover { transform: translateY(-6px); box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff; }

    /* Asana content inside card */
    .feature-card h3 {
        margin: 0 0 10px 0;
        font-size: 1.05rem;
        color: #ff00ff;
    }
    .asana-img {
        width: 100%;
        height: 170px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 12px;
        background: #111;
        border: 1px solid rgba(255,255,255,0.03);
    }
    .feature-card p {
        margin: 0;
        color: #d0d0d0;
        font-size: 0.95rem;
        line-height: 1.45;
        text-align: left;
    }

    /* Logout Button same as dashboard */
    .logout-btn {
        display: block;
        width: 220px;
        max-width: 80%;
        padding: 14px;
        margin: 28px auto 60px auto;
        background: rgba(25,25,25,0.95);
        border-radius: 14px;
        color: #fff;
        text-decoration: none;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 0 18px #ff00ff, 0 0 30px #00ffff;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .logout-btn:hover { transform: translateY(-6px) scale(1.03); box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff; }

    /* Responsive */
    @media (max-width: 1024px) {
        .features-container { grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .feature-card { min-height: 300px; }
    }
    @media (max-width: 600px) {
        .header { padding: 14px 12px; justify-content: center; text-align: center; }
        .header h2 { font-size: 1.4rem; text-align: center; width: 100%; }
        .quote-box { flex: 1 1 100%; width: 100%; max-width: none; font-size: 1rem; padding: 12px; margin-top: 6px; }
        .features-container { grid-template-columns: 1fr; gap: 16px; padding: 0 8px; }
        .feature-card { min-height: auto; }
        .asana-img { height: 160px; }
    }
</style>
</head>
<body>

    <!-- Header: same welcome + quote placement -->
    <div class="header">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
        <div class="quote-box" id="dailyQuote" onclick="showQuote()">Click for Daily Motivation 🌟</div>
    </div>

    <main class="main">
        <!-- Gentle medical disclaimer -->
        <div class="note">
            Note: these yoga practices are presented for relaxation, gentle stretching and breath work. Please consult your healthcare provider before practising any exercise if you are receiving treatment or have medical concerns.
        </div>

        <div class="features-container">
            <?php
            // 20 gentle asanas suitable for relaxation/rehabilitation (refer images and consult doctor)
            $asanas = [
                ["name"=>"Tadasana (Mountain Pose)", "img"=>"images/tadasana.jpg", "desc"=>"Stand tall with feet together or hip-width apart. Ground through the feet and lengthen the spine. Helps improve posture and gentle grounding. Encourages mindful breathing and body awareness. Safe starting pose to build balance and calm."],
                ["name"=>"Vajrasana (Thunderbolt Pose)", "img"=>"images/vajrasana.jpg", "desc"=>"Kneel and sit back on heels with spine straight. Place hands on thighs and breathe slowly. Promotes calm digestion and steady breathing. Good seated position for short meditations. Gentle and safe when done with cushions for comfort."],
                ["name"=>"Sukhasana (Easy Pose)", "img"=>"images/sukhasana.jpg", "desc"=>"Cross-legged comfortable seated posture. Keep spine long and shoulders relaxed. Supports mindful breathing and meditation practice. Helps reduce mental stress and encourages gentle hip openness. Use props under hips if knees feel strained."],
                ["name"=>"Balasana (Child's Pose)", "img"=>"images/child_pose.jpg", "desc"=>"Kneel and fold forward, resting forehead on a cushion. Arms can be by the sides or extended forward. Soothing for the nervous system and calming for anxiety. Gently stretches lower back and hips without strain. Use pillows to support chest if breathing is shallow."],
                ["name"=>"Setu Bandha (Bridge Pose) - supported", "img"=>"images/bridge_pose.jpg", "desc"=>"Lie on back and lift hips, support with a block or bolster under sacrum. Opens chest and encourages gentle circulation. Enhances relaxed breathing and can ease tension in the back. Use support; avoid deep backbend if uncomfortable. Hold briefly and breathe steadily."],
                ["name"=>"Viparita Karani (Legs-Up-The-Wall)", "img"=>"images/legs_up_wall.jpg", "desc"=>"Lie on back with legs resting vertical against a wall or supported on cushions. Restorative pose that reduces leg fatigue and promotes relaxation. Encourages gentle venous return and calming. Great for short restorative breaks. Remain comfortable with props as needed."],
                ["name"=>"Shavasana (Corpse Pose) - guided", "img"=>"images/shavasana.jpg", "desc"=>"Lie comfortably on back with support where needed; eyes closed. Focus on slow, even breathing for full-body relaxation. Excellent for deep rest and reducing stress levels. Great to finish a short practice or guided meditation. Use blanket for warmth and comfort."],
                ["name"=>"Sukha Pranayama (Easy Breath) - practice", "img"=>"images/breathing.jpg", "desc"=>"Sit comfortably and take slow, equal inhales and exhales through the nose. Practice 4–6 breaths per minute for calming effect. Supports stress reduction and clearer focus. Can be done seated or lying down. Stop if dizziness occurs; keep breaths gentle."],
                ["name"=>"Bhujangasana (Cobra) - gentle", "img"=>"images/cobra_pose.jpg", "desc"=>"Lie on belly and lift chest slightly using back muscle . Keep elbows softly bent and avoid compression. Opens the chest gently and supports improved breathing capacity. Strengthens back in a mild way; stop if any discomfort in neck/back. Use blanket under pelvis for comfort."],
                ["name"=>"Ardha Matsyendrasana (Seated Half Twist) - gentle", "img"=>"images/half_twist.jpg", "desc"=>"Sit upright and twist gently, keeping the spine long. Twist within comfort and breathe into the torso. Stimulates gentle spinal mobility and digestion. Avoid forceful twists; keep movements small. Use support under hips if needed."],
                ["name"=>"Trikonasana (Triangle Pose) - supported", "img"=>"images/trikonasana.jpg", "desc"=>"Stand with feet wide, reach forward and tilt to side with hand on a block. Keeps chest open while protecting the lower back. Improves side-body stretch and gentle balance. Use wall or chair support if standing is tiring. Keep movements steady."],
                ["name"=>"Uttanasana (Standing Forward Fold) - supported", "img"=>"images/uttanasana.jpg", "desc"=>"Hinge from hips and fold forward, hands on blocks or chair if needed. Relieves mild tension in the back and hamstrings while encouraging relaxation. Bend knees slightly to reduce strain. Use a chair for supported forward fold . Breathe softly into the belly."],
                ["name"=>"Paschimottanasana (Seated Forward Bend) - gentle", "img"=>"images/paschimottanasana.jpg", "desc"=>"Sit with legs extended and fold from the hips with back long. Keep the bend gentle—support knees with bolsters if needed. Calms the nervous system and soothes the mind when approached carefully. Stimulates gentle stretch in the back and hamstrings."],
                ["name"=>"Anjaneyasana (Low Lunge) - gentle", "img"=>"images/low_lunge.jpg", "desc"=>"Step one foot forward and softly lower back knee, keeping hips level. Gentle hip opener that relieves stiffness and supports circulation in the legs. Keep the front knee aligned and use blocks for hands. Breathe steadily and avoid deep backbends. Use support to keep the pose comfortable."],
                ["name"=>"Padmasana variation (Seated with support)", "img"=>"images/padmasana.jpg", "desc"=>"Half-lotus using cushions. Opens hips and creates a stable seat for meditation. Encourages calm breathing and extended focus. Use cushions or sit on a folded blanket to ease tension. Stop if knees feel strained and choose easier seat options."],
                ["name"=>"Naukasana (Boat Pose) - modified", "img"=>"images/navasana.jpg", "desc"=>"Seated with knees bent, lift chest and engage core lightly—hold hands behind knees. Strengthens the core gently and improves posture. Keep the lower back long and supported by sitting on a cushion. Avoid straining; keep holds short and breathable. Modify by keeping feet on the ground."],
                ["name"=>"Gentle Neck & Shoulder Release", "img"=>"images/neck_release.jpg", "desc"=>"Seated , perform slow neck rolls and shoulder shrugs with breath. Releases tension from shoulders and upper back—common stress-holding areas. Helps reduce discomfort from prolonged treatment side effects. Keep movements stop if any pain. Combine with deep breathing."],
                ["name"=>"Supported Cat-Cow (on chair/bed)", "img"=>"images/cat_cow.jpg", "desc"=>"Sit on a chair and alternate gentle arch and rounding of the spine with breath. Encourages spinal mobility and mindful breath-synchronized movement. Easy on joints and adaptable to many energy levels. Use slow and comfortable speed. Excellent to relieve stiffness after sitting."],
                ["name"=>"Legs & Ankle Mobility (simple circles)", "img"=>"images/leg_mobility.jpg", "desc"=>"While seated, move ankles and knees with gentle circles and flexion. Improves circulation and prevents stiffness during long rest periods. Very low effort and safe—great bedside exercise. Keep movements small and comfortable; take breaks when tired. Helps maintain joint range gently."],
                ["name"=>"Guided Body Scan ", "img"=>"images/body_scan.jpg", "desc"=>"Lie comfortably with support and scan attention through the body, relaxing each area. Encourages deep relaxation and reduces mental load. Can be paired with soft breath awareness or guided audio. Very gentle and adaptable to short or longer sessions. Use pillow/blanket for full comfort."]
            ];

            // print each as a "feature-card" (styled like dashboard feature)
            foreach ($asanas as $a) {
                echo '<div class="feature-card">';
                echo '<h3>' . htmlspecialchars($a['name']) . '</h3>';
                // image: keep alt text and a fallback inline style if missing
                echo '<img class="asana-img" src="' . htmlspecialchars($a['img']) . '" alt="' . htmlspecialchars($a['name']) . ' image" onerror="this.style.display=\'none\'">';
                // break description into readable lines (the text contains multiple sentences)
                echo '<p>' . nl2br(htmlspecialchars($a['desc'])) . '</p>';
                echo '</div>';
            }
            ?>
        </div>

        <a href="dashboard/logout.php" class="logout-btn">Logout</a>
    </main>

<script>
/* Motivational quotes tuned for gentle motivation (different from dashboard) */
const quotes = [
    "🌟 Small steps, gentle breaths — progress is made one moment at a time. 🌟",
    "Today, choose rest and kind movement. Your body will thank you. 💪",
    "🧘 Breathe deeply. Let each exhale soften what no longer serves you. 🧘",
    "Courage is the quiet decision to try again — be gentle with yourself. 😊",
    "🌟 Presence is the greatest gift you can give your mind and body. 🕊️",
    "Focus on what you can do today — even small actions have big meaning. 💪",
    "Resting is not giving up; it's preparing for the next step. 🔑",
    "A calm breath can transform a busy mind — return to it often. 🧘",
    "Listen to your body, respond with kindness, and move with care. 🧠",
    "Choose one gentle act today — and celebrate it. 🕊️"
];

function showQuote(){
    const i = Math.floor(Math.random() * quotes.length);
    document.getElementById('dailyQuote').innerText = quotes[i];
}
// set daily (or random) on load
showQuote();
</script>
</body>
</html>
