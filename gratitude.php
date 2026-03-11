<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// DB connect
$conn = new mysqli("localhost", "root", "", "care_companion");
if ($conn->connect_error) { die("DB Connection Failed: " . $conn->connect_error); }

// Add note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['note'])) {
    $note = $conn->real_escape_string($_POST['note']);
    $tag = $conn->real_escape_string($_POST['tag']);
    $mood = $conn->real_escape_string($_POST['mood']);
    $image_path = "";

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) { mkdir($targetDir, 0777, true); }
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image_path = $targetFile;
        }
    }
    $conn->query("INSERT INTO gratitude_notes (user_id, note, tag, mood, image_path) 
                  VALUES ('$user_id', '$note', '$tag', '$mood', '$image_path')");
}

// Pin toggle
if (isset($_GET['pin'])) {
    $note_id = intval($_GET['pin']);
    $conn->query("UPDATE gratitude_notes SET pinned = 1 - pinned WHERE id='$note_id' AND user_id='$user_id'");
    header("Location: gratitude.php");
    exit();
}

// Fetch notes
$result = $conn->query("SELECT * FROM gratitude_notes WHERE user_id='$user_id' ORDER BY pinned DESC, created_at DESC");
$notes = $result->fetch_all(MYSQLI_ASSOC);

// Streak calculation
$streak = 0;
$dates = [];
foreach ($notes as $n) { $dates[] = date("Y-m-d", strtotime($n['created_at'])); }
$today = date("Y-m-d");
while (in_array($today, $dates)) {
    $streak++;
    $today = date("Y-m-d", strtotime($today . " -1 day"));
}

// Reflection and quotes
$randomNote = count($notes) > 0 ? $notes[array_rand($notes)]['note'] : "";
$quotes = [
    "Gratitude turns ordinary days into blessings.",
    "Happiness grows when shared with others.",
    "You are enough, just as you are.",
    "Appreciate the little things; they matter most.",
    "Every sunrise brings a new reason to smile."
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gratitude Journal 🌸</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Poppins',sans-serif;
    background:#0a0a0a;
    color:#fff;
    margin:0;padding:0;
    overflow-x:hidden;
}
.header {
    padding:20px 40px;
    display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;
}
.header h2 {
    color:#ff00ff;
    text-shadow:0 0 12px #ff00ff,0 0 20px #00ffff;
}
.streak {
    font-size:1rem;
    color:#00ffff;
    text-shadow:0 0 10px #00ffff;
}
.container {
    width:92%;
    max-width:1150px;
    margin:20px auto 60px auto;
}
.note-form {
    background:rgba(20,20,20,.95);
    padding:20px;
    border-radius:14px;
    margin-bottom:20px;
    box-shadow:0 0 15px rgba(0,255,255,.3);
    animation:fadeIn .8s ease;
}
.note-form textarea,
.note-form select,
.note-form input[type=file],
.note-form button {
  width:100%;
  margin:8px 0;
  padding:12px;
  border-radius:10px;
  border:none;
  font-size:1rem;
  background:rgba(30,30,30,.9);
  color:#fff;
  transition:all .3s;
}
.note-form textarea:focus,
.note-form select:focus,
.note-form input:focus {
    outline:none;
    box-shadow:0 0 10px #00ffff,0 0 20px #ff00ff;
}
.note-form button {
    background:linear-gradient(90deg,#ff00ff,#00ffff);
    color:#111;
    font-weight:600;
    cursor:pointer;
}
.note-form button:hover {
    transform:translateY(-4px);
    box-shadow:0 0 20px #ff00ff,0 0 30px #00ffff;
}
.search-box input {
    width:100%;
    padding:12px;
    border-radius:10px;
    border:none;
    margin:20px 0;
    font-size:1rem;
    background:rgba(25,25,25,.9);
    color:#fff;
}
.filter-buttons {margin:10px 0;display:flex;gap:10px;flex-wrap:wrap;}
.filter-buttons button {
    background:#222;
    color:#fff;
    padding:8px 14px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    box-shadow:0 0 6px #00ffff;
}
.filter-buttons button:hover {
    background:#00ffff;
    color:#111;
}
.notes-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}
.note-card {
    background:rgba(15,15,15,.95);
    padding:18px;
    border-radius:14px;
    box-shadow:0 0 14px rgba(0,255,255,.25);
    display:flex;
    flex-direction:column;
    min-height:260px;
    transition:transform .2s;
}
.note-card:hover {transform:translateY(-6px);}
.note-card img {max-width:100%;border-radius:10px;margin:10px 0;}
.note-card .tag {font-size:.9rem;color:#ff00ff;}
.note-card .mood {font-size:.8rem;color:#00ffff;}
.ai-reply {margin-top:auto;font-style:italic;color:#00ffff;font-size:.9rem;}
.pin-btn {
    margin-top:10px;padding:6px;border:none;border-radius:8px;
    cursor:pointer;background:#222;color:#fff;
}
.pin-btn:hover {background:#ff00ff;color:#111;}
.reflection-box {
    background:rgba(25,25,25,.95);
    padding:15px;border-radius:12px;margin:20px 0;
    box-shadow:0 0 10px rgba(255,0,255,.3);
    font-style:italic;color:#ccc;
}
.logout-btn {
    display:block;width:220px;padding:14px;margin:30px auto;
    background:linear-gradient(90deg,#00ffff,#ff00ff);
    color:#111;text-align:center;border-radius:14px;
    font-weight:600;text-decoration:none;
    box-shadow:0 0 18px #ff00ff,0 0 30px #00ffff;
    transition:transform .2s;
}
.logout-btn:hover {transform:translateY(-6px);}
.chatbox-btn {
    position:fixed;
    bottom:30px;right:30px;
    background:linear-gradient(90deg,#ff00ff,#00ffff);
    color:#111;
    width:65px;height:65px;
    border-radius:50%;
    font-size:1.8rem;
    display:flex;justify-content:center;align-items:center;
    cursor:pointer;
    box-shadow:0 0 25px #ff00ff,0 0 35px #00ffff;
}
.chatbox {
    position:fixed;
    bottom:110px;right:30px;
    background:rgba(20,20,20,.95);
    padding:20px;
    border-radius:14px;
    width:260px;
    box-shadow:0 0 20px #00ffff,0 0 25px #ff00ff;
    display:none;
    animation:fadeIn .5s ease;
}
.chatbox p {margin:0;color:#fff;font-style:italic;}
@keyframes fadeIn {from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
</style>
</head>
<body>

<div class="header">
  <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 🌸</h2>
  <div class="streak">🔥 Streak: <?php echo $streak; ?> days</div>
</div>

<div class="container">

<!-- Reflection -->
<?php if($randomNote): ?>
<div class="reflection-box">
  🌟 Reflection: “<?php echo htmlspecialchars($randomNote); ?>”
</div>
<?php endif; ?>

<!-- Add Note -->
<form class="note-form" method="post" enctype="multipart/form-data">
  <textarea name="note" placeholder="Write what you're grateful for today 🌷" required></textarea>
  <select name="tag">
    <option value="">Select Category</option>
    <option>Family</option><option>Health</option><option>Career</option>
    <option>Friends</option><option>Nature</option>
  </select>
  <select name="mood">
    <option value="">Select Mood</option>
    <option>Happy</option><option>Sad</option>
    <option>Calm</option><option>Excited</option>
    <option>Grateful</option>
  </select>
  <input type="file" name="image" accept="image/*">
  <button type="submit">✨ Save Note</button>
</form>

<!-- Search + Filters -->
<div class="search-box">
  <input type="text" id="searchInput" placeholder="Search your notes...">
</div>
<div class="filter-buttons">
  <button onclick="filterTag('')">All</button>
  <button onclick="filterTag('Family')">Family</button>
  <button onclick="filterTag('Health')">Health</button>
  <button onclick="filterTag('Career')">Career</button>
  <button onclick="filterTag('Friends')">Friends</button>
  <button onclick="filterTag('Nature')">Nature</button>
</div>

<!-- Notes Grid -->
<div id="notesGrid" class="notes-grid">
<?php foreach($notes as $n): ?>
  <div class="note-card" data-note="<?php echo htmlspecialchars($n['note']); ?>" data-tag="<?php echo $n['tag']; ?>">
    <div class="tag">#<?php echo $n['tag'] ?: 'General'; ?></div>
    <?php if(!empty($n['mood'])): ?><div class="mood">Mood: <?php echo htmlspecialchars($n['mood']); ?></div><?php endif; ?>
    <p><?php echo htmlspecialchars($n['note']); ?></p>
    <?php if($n['image_path']): ?>
      <img src="<?php echo $n['image_path']; ?>" alt="Note Image">
    <?php endif; ?>
    <small><?php echo $n['created_at']; ?></small>

    <!-- Customized AI Reply -->
    <div class="ai-reply">
    <?php
    $noteText = strtolower($n['note']);
    $mood = strtolower($n['mood'] ?? '');
    $replies = [];

    $templates = [
        'family' => ["💖 Your family love shines through this note!","👨‍👩‍👧‍👦 Family bonds are a source of joy and warmth.","💞 Cherishing your loved ones is always beautiful!"],
        'health' => ["💪 Taking care of yourself is a gift!","🩺 Your health awareness is inspiring!","🌿 Small steps towards health make a big difference!"],
        'career' => ["🚀 Every effort is building your dream!","🏆 Your dedication will pay off soon!","💼 Keep pushing forward, success is near!"],
        'friend' => ["🤝 Friends like these light up your life!","💬 Sharing joy with friends strengthens bonds!","🌟 True friends make the heart brighter!"],
        'nature' => ["🌿 Nature’s beauty mirrors your inner peace.","🍃 Every small moment in nature is magical.","🌼 The world blooms when you notice it!"]
    ];
    $moodTemplates = [
        'happy' => ["😄 Happiness surrounds you today!","🌞 Keep smiling, joy is contagious!"],
        'sad' => ["🌈 Even small joys matter, stay strong!","💌 Sending warmth to lighten your mood!"],
        'calm' => ["🌿 Peace is within you.","🕊️ Breathe, relax, and enjoy this moment."],
        'grateful' => ["💖 Gratitude amplifies happiness!","🌸 Your thankfulness inspires positivity!"],
        'excited' => ["🚀 Energy and excitement are your strengths!","🎉 Let this enthusiasm drive your day!"]
    ];

    foreach($templates as $key => $list){
        if(strpos($noteText,$key)!==false) $replies[] = $list[array_rand($list)];
    }
    if(!empty($mood) && isset($moodTemplates[$mood])) $replies[] = $moodTemplates[$mood][array_rand($moodTemplates[$mood])];
    if(empty($replies)){
        $fallback = ["✨ What a beautiful thought!","🌟 Keep nurturing this positivity.","💫 Every gratitude moment counts!"];
        $replies[] = $fallback[array_rand($fallback)];
    }
    echo $replies[array_rand($replies)];
    ?>
    </div>

    <!-- Pin -->
    <form method="get">
      <button type="submit" name="pin" value="<?php echo $n['id']; ?>" class="pin-btn">
        <?php echo $n['pinned'] ? "📌 Unpin" : "📍 Pin"; ?>
      </button>
    </form>
  </div>
<?php endforeach; ?>
</div>

<a href="dashboard/logout.php" class="logout-btn">Logout</a>
</div>

<!-- Floating Chatbox for Quotes -->
<div class="chatbox" id="chatbox">
  <p id="quoteText">💬 Click the bubble again for a new quote!</p>
</div>
<div class="chatbox-btn" onclick="toggleChatbox()">💭</div>

<script>
const quotes = <?php echo json_encode($quotes); ?>;
function toggleChatbox(){
  const box=document.getElementById('chatbox');
  const text=document.getElementById('quoteText');
  if(box.style.display==='block'){
    const randomQuote=quotes[Math.floor(Math.random()*quotes.length)];
    text.textContent="✨ "+randomQuote;
  } else {
    box.style.display='block';
  }
}
document.getElementById('searchInput').addEventListener('input',function(){
  const filter=this.value.toLowerCase();
  document.querySelectorAll('.note-card').forEach(card=>{
    const text=card.getAttribute('data-note').toLowerCase();
    card.style.display=text.includes(filter)?'block':'none';
  });
});
function filterTag(tag){
  document.querySelectorAll('.note-card').forEach(card=>{
    card.style.display= tag==='' || card.getAttribute('data-tag')===tag ? 'block':'none';
  });
}
</script>
</body>
</html>
