<?php
session_start();
// allow either session key (many of your files used 'user_name' or 'username')
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest');
// if you want to force login redirect, uncomment below
if (!isset($_SESSION['user_name']) && !isset($_SESSION['username'])) {
    // header("Location: login.html"); exit();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Path of Hope — Care Companion</title>

<!-- Poppins font (same as your other pages) -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

<style>
/* -------------- Base / reset -------------- */
*{box-sizing:border-box}
html,body{height:100%;margin:0}
body{
  font-family: "Poppins", sans-serif;
  background:#0a0a0a;
  color:#fff;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  line-height:1.45;
}

/* -------------- Header (same look & placement) -------------- */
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
  flex:1 1 45%;
  min-width:0;
  text-align:left;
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
  min-height:60px;
  cursor:pointer;
  transition:transform .18s ease,box-shadow .18s ease;
  flex:0 1 48%;
  max-width:600px;
}
.quote-box:hover{ transform:scale(1.02); box-shadow:0 0 32px #00ffff,0 0 56px #ff00ff; }

/* -------------- Page container -------------- */
.main{
  width:94%;
  max-width:1200px;
  margin:22px auto 36px auto;
  padding:0 12px;
}

/* -------------- Notes / intro -------------- */
.note{
  color:#cfcfcf;
  background:rgba(255,255,255,0.02);
  padding:12px 14px;
  border-radius:10px;
  margin-bottom:18px;
  border:1px solid rgba(255,255,255,0.02);
}

/* -------------- Features (stacked full-width cards) -------------- */
.features-container{
  display:grid;
  grid-template-columns:1fr; /* stacked vertically, full width */
  gap:22px;
  align-items:stretch;
}

/* Feature card: reuse glow + sheen from your meditation/diet pages */
.feature-card{
  position:relative;
  overflow:hidden;
  background:rgba(25,25,25,0.95);
  padding:20px;
  border-radius:14px;
  color:#fff;
  text-decoration:none;
  transition:transform .22s ease,box-shadow .22s ease;
  box-shadow:inset 0 0 12px rgba(0,255,224,0.3);
  display:flex;
  flex-direction:column;
}
.feature-card::before{
  content:"";
  position:absolute;
  inset:0;
  border-radius:14px;
  pointer-events:none;
  box-shadow:0 0 28px rgba(255,0,255,0.06), 0 0 44px rgba(0,255,255,0.03) inset;
  mix-blend-mode:screen;
}
.feature-card::after{
  content:"";
  position:absolute;
  top:-120%;
  left:-40%;
  width:60%;
  height:260%;
  transform:rotate(25deg);
  background:linear-gradient(120deg, rgba(255,255,255,0.00) 0%, rgba(255,255,255,0.06) 45%, rgba(255,255,255,0.12) 50%, rgba(255,255,255,0.06) 55%, rgba(255,255,255,0.00) 100%);
  filter:blur(10px);
  opacity:0.22;
  pointer-events:none;
  animation:shine 4.5s linear infinite;
}
@keyframes shine{0%{transform:translateX(-120%) rotate(25deg)}100%{transform:translateX(220%) rotate(25deg)}}
.feature-card:hover{ transform:translateY(-6px); box-shadow:0 0 28px #ff00ff, 0 0 46px #00ffff; }

/* Card title */
.feature-card h3{
  margin:0 0 12px 0;
  color:#ff00ff;
  font-size:1.05rem;
}

/* Story layout: side-by-side on desktop, stacked on mobile */
.story-layout{
  display:flex;
  gap:16px;
  align-items:flex-start;
}
.story-content{
  flex:2 1 0;
  /* removed fixed max-height and internal scrolling so the card expands with content */
  padding-right:6px;
}
.story-content p{
  margin:10px 0;
  text-align:justify;
  color:#eaeaea;
  white-space:pre-wrap;
}

/* optional image styling (if you add photos) */
.story-image{
  width:100%;
  max-height:220px;
  object-fit:cover;
  border-radius:10px;
  margin:10px 0;
  border:1px solid rgba(255,255,255,0.03);
}

/* moral / conclusion panel */
.moral{
  flex:1 1 220px;
  background:rgba(255,255,255,0.02);
  border:1px solid rgba(255,0,255,0.06);
  padding:12px;
  border-radius:10px;
  color:#ffd6ff;
  font-weight:600;
  min-width:180px;
  /* removed fixed max-height and internal scrolling so the moral expands with content */
}
.moral h4{ margin:0 0 8px 0; color:#ffb3ff }
.moral p{ margin:0; color:#ffd6ff; line-height:1.35; font-weight:500; }

/* subtle scrollbars (kept but no longer necessary for story content) */
.story-content::-webkit-scrollbar, .moral::-webkit-scrollbar{ width:8px }
.story-content::-webkit-scrollbar-thumb, .moral::-webkit-scrollbar-thumb{ background:rgba(255,255,255,0.06); border-radius:6px }

/* -------------- Logout button centered, same glow -------------- */
.logout-btn{
  display:block;
  width:220px;
  max-width:80%;
  padding:14px;
  margin:26px auto 60px auto;
  background:rgba(25,25,25,0.95);
  border-radius:14px;
  color:#fff;
  text-decoration:none;
  text-align:center;
  font-weight:600;
  box-shadow:0 0 18px #ff00ff, 0 0 30px #00ffff;
  transition:transform .18s ease,box-shadow .18s ease;
}
.logout-btn:hover{
  transform:translateY(-6px);
  box-shadow:0 0 28px #ff00ff,0 0 46px #00ffff;
}

/* -------------- Responsive adjustments -------------- */
@media (max-width:1024px){
  .header{ padding:18px 26px }
  .header h2{ font-size:clamp(1.35rem,1rem + 2.0vw,1.8rem) }
  /* removed mobile/tablet max-height rules so cards expand naturally */
}
@media (max-width:700px){
  .header{ padding:14px 12px; justify-content:center; text-align:center }
  .header h2{ text-align:center }
  .quote-box{ width:100%; margin-top:8px }
  .story-layout{ flex-direction:column }
  .moral{ width:100% }
  /* removed mobile max-height so card expands with content */
}
</style>
</head>
<body>

  <!-- Header: welcome + daily quote (same placement & style) -->
  <div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
    <div class="quote-box" id="dailyQuote" onclick="showQuote()">Click for Daily Inspiration 🌟</div>
  </div>

  <main class="main">
    <div class="note">
      Path of Hope — a curated collection of real-life survivor journeys and short parables to inspire courage and resilience. These stories are for encouragement and not medical advice.
    </div>

    <div class="features-container">

      <!-- 1) Collection overview (first feature box: Path-of-Hope title + description) -->
      <section class="feature-card" aria-labelledby="path-title">
        <h3 id="path-title"> 🌟 Path-of-Hope — Collection 🌟</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>This Path-of-Hope collection brings together survivor stories, parables, and inspiring journeys to remind us that resilience, community and small acts of courage create meaning even in hard seasons. Read each story, breathe between paragraphs, and take what comforts you. If any story brings up feelings, please reach out to your support person or health team — you don't have to carry things alone.</p>
            <p>Below you'll find long-form survivor narratives followed by shorter parables. On wide screens the conclusion (moral) appears at the right; on phones the moral will appear after the story. The design mirrors the glowing look of your other pages for consistent visual language across the app.</p>
          </div>

          <aside class="moral" aria-label="collection-moral">
            <h4>Why this collection?</h4>
            <p>Because hope is built of small moments and shared stories. These pages hold examples of people who found ways to move forward; take what you need and discard the rest.</p>
          </aside>
        </div>
      </section>

      <!-- 2) Yuvraj Singh (full story text provided) -->
      <article class="feature-card" aria-labelledby="yuvraj-title">
        <h3 id="yuvraj-title">🌟 Path of Hope – Yuvraj Singh’s Journey</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>Yuvraj Singh, one of India’s greatest cricketers, is not just remembered for his six sixes in the 2007 T20 World Cup, but also for his incredible fight against cancer.</p>
            <p>In 2011, during the peak of his career, Yuvraj was diagnosed with a rare type of lung cancer (germ cell cancer in the left lung). At that time, he was playing international cricket, but he started experiencing constant coughing, chest pain, and difficulty in breathing. Even then, he continued playing matches for India, hiding his illness because of his commitment to the game.</p>
            <p>Soon, his health worsened, and he finally underwent medical tests which confirmed his cancer. For many, this would have been the end of their career, but Yuvraj was determined not to give up.</p>
            <p>He went to the USA for treatment and underwent chemotherapy. The journey was not easy — he lost weight, lost his hair, and often felt weak. The days in the hospital were some of the darkest times of his life. But he always believed in one thing: “I will come back stronger.”</p>
            <p>During treatment, Yuvraj used to read motivational books, meditate, and stay connected with fans who supported him. His family stood by him at every step, giving him the strength to fight.</p>
            <p>After months of treatment, Yuvraj defeated cancer and returned to cricket in 2012. His comeback was celebrated across the world as a story of courage and determination. He even founded the YouWeCan Foundation to help cancer patients with early detection, awareness, and financial support.</p>
            <p>Today, Yuvraj Singh is not just a cricket legend but a symbol of hope for millions of cancer fighters. His journey shows that with courage, family support, and strong willpower, it is possible to overcome even the toughest battles in life.</p>
            <p>His story is a reminder: “Cancer is just one chapter in your life, not the whole story.”</p>
          </div>

          <aside class="moral" aria-label="yuvraj-moral">
            <h4>Conclusion / Moral</h4>
            <p>Hope + action + community = powerful recovery. Use support, keep small rituals, and let purpose guide your next steps.</p>
          </aside>
        </div>
      </article>

      <!-- 3) Manisha Koirala -->
      <article class="feature-card" aria-labelledby="manisha-title">
        <h3 id="manisha-title">🌟 Manisha Koirala — From Darkness to Light</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>Manisha Koirala, a celebrated Bollywood actress, was at the height of her career when life took an unexpected turn. In 2012, she was diagnosed with ovarian cancer. The news shocked her fans worldwide.</p>
            <p>Her treatment began in the United States, where she had to undergo major surgery and multiple rounds of chemotherapy. It was a painful journey — she lost her hair, her energy, and often her will to keep going. There were days when she thought she would not survive.</p>
            <p>But Manisha refused to let cancer define her. With meditation, family support, and positivity, she slowly regained her strength. She openly shared her struggles with the world, becoming a voice of courage for many cancer patients.</p>
            <p>Throughout treatment she emphasized small daily practices — breathing exercises, gratitude, and gentle movement — to help rebuild energy. She also shared candid reflections about fear, hope, and the value of accepting help.</p>
            <p>Today, Manisha is cancer-free and has returned to films and writing. She also works as a motivational speaker, spreading the message that life after cancer is not only possible but can be meaningful and beautiful.</p>
            <p>Her openness turned private struggle into public advocacy, encouraging conversations about early detection and mental wellbeing.</p>
          </div>

          <aside class="moral" aria-label="manisha-moral">
            <h4>Conclusion / Moral</h4>
            <p>Vulnerability can be a source of strength. Sharing your story helps both you and others find courage and community.</p>
          </aside>
        </div>
      </article>

      <!-- 4) Lisa Ray -->
      <article class="feature-card" aria-labelledby="lisa-title">
        <h3 id="lisa-title">🌟 Lisa Ray — Fighting the Rare Cancer</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>Lisa Ray, a Canadian-Indian actress and model, was diagnosed in 2009 with multiple myeloma, a rare and serious blood cancer. At a time when many would withdraw, she turned her voice outward.</p>
            <p>Lisa underwent stem cell therapy and long courses of treatment. The experience was painful and uncertain; yet she used her profile to raise awareness about the disease and to speak candidly about the emotional reality of living with cancer.</p>
            <p>Her openness broke stigmas and created solidarity: people learned about symptoms, treatments, and the importance of research. Over time, Lisa entered remission and continued to act, write, and advocate.</p>
            <p>Her story is as much about medical care as about the power of storytelling — sharing what you learn to help others navigate similar paths.</p>
          </div>

          <aside class="moral" aria-label="lisa-moral">
            <h4>Conclusion / Moral</h4>
            <p>Advocacy and honesty about illness create resources and reduce isolation. Your voice matters beyond your own healing.</p>
          </aside>
        </div>
      </article>

      <!-- 5) Terry Fox -->
      <article class="feature-card" aria-labelledby="terry-title">
        <h3 id="terry-title">🌟 Terry Fox — The Marathon of Hope</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>Terry Fox lost his right leg to bone cancer at 18. Instead of surrendering to tragedy, he embarked on a monumental project: to run across Canada to raise money for cancer research.</p>
            <p>In 1980 he began his Marathon of Hope, running nearly a marathon each day on a prosthetic leg. His courage inspired communities across the country to join his cause and donate to research.</p>
            <p>Though illness eventually forced him to stop and he passed away in 1981, the Marathon of Hope left a legacy. The Terry Fox Run is now an international event that has raised millions for research.</p>
            <p>Terry's determination showed how one person’s purpose can mobilize the world and bring sustained attention and funding to a cause.</p>
          </div>

          <aside class="moral" aria-label="terry-moral">
            <h4>Conclusion / Moral</h4>
            <p>A single determined act can spark global compassion; legacy is built by purpose and collective follow-through.</p>
          </aside>
        </div>
      </article>

      <!-- 6) Lance Armstrong -->
      <article class="feature-card" aria-labelledby="lance-title">
        <h3 id="lance-title">🌟 Lance Armstrong — Back to the Top</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>Lance Armstrong, a world-class cyclist, was diagnosed in 1996 with advanced testicular cancer that had spread to his brain and lungs. He underwent surgeries and intensive chemotherapy.</p>
            <p>With intensive treatment and rehabilitation he returned to professional cycling and won the Tour de France multiple times. His recovery inspired millions around the world. Later controversies complicate his legacy, but his early recovery story remains an example of determination and the power of focused rehabilitation.</p>
            <p>Armstrong also founded Livestrong, a foundation that has supported many patients and survivors through information and resources.</p>
          </div>

          <aside class="moral" aria-label="lance-moral">
            <h4>Conclusion / Moral</h4>
            <p>Recovery can be messy and nuanced. Determination and support help people return to meaningful life, but integrity and complexity matter too.</p>
          </aside>
        </div>
      </article>

      <!-- 7) The Broken Pot (parable) -->
      <article class="feature-card" aria-labelledby="pot-title">
        <h3 id="pot-title">🌟 The Broken Pot</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>A farmer carried two pots of water every day. One pot was perfect, the other had a crack. By the time he reached home, the cracked pot was always half empty.</p>
            <p>Feeling useless, the cracked pot told the farmer, “I’m sorry. I waste your effort every day.”</p>
            <p>The farmer smiled and said, “Look at the path we walk.” The cracked pot saw flowers blooming along its side of the path.</p>
            <p>The farmer explained, “I planted seeds there, and you watered them every day. Without your flaw, we wouldn’t have these flowers.”</p>
            <p>The pot finally felt proud—it had brought beauty into the world, even with its cracks.</p>
          </div>

          <aside class="moral" aria-label="pot-moral">
            <h4>Conclusion / Moral</h4>
            <p>Our flaws can produce unexpected beauty. What feels like a weakness can become someone else’s blessing.</p>
          </aside>
        </div>
      </article>

      <!-- 8) Rainbow Bridge -->
      <article class="feature-card" aria-labelledby="rainbow-title">
        <h3 id="rainbow-title">🌈 The Secret of the Rainbow Bridge</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>Long ago, a village surrounded by mountains often lost crops to storms and sank into despair. A curious boy named Arav saw the rainbow after storms and wondered where it went.</p>
            <p>He followed it through mud and cliffs and found a hidden valley full of flowers and water. When he led the villagers there, they found new farmland and a source of hope.</p>
            <p>From then on, they greeted storms with patience, knowing the rainbow would bring new possibility.</p>
          </div>

          <aside class="moral" aria-label="rainbow-moral">
            <h4>Conclusion / Moral</h4>
            <p>Storms are temporary; often hope waits just beyond the struggle.</p>
          </aside>
        </div>
      </article>

      <!-- 9) Lumi the Firefly -->
      <article class="feature-card" aria-labelledby="lumi-title">
        <h3 id="lumi-title">🐾 The Tale of Lumi, the Little Firefly</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>In a dense forest, Lumi the tiny firefly barely flickered. One stormy night he discovered a kitten caught in thorns. His faint light guided the kitten to safety. Encouraged, he helped more animals to shelter, and with each act his light grew.</p>
            <p>By the end of the storm, every creature was safe and Lumi had learned that even the smallest spark matters.</p>
          </div>

          <aside class="moral" aria-label="lumi-moral">
            <h4>Conclusion / Moral</h4>
            <p>Even small acts of kindness and courage create light in dark times.</p>
          </aside>
        </div>
      </article>

      <!-- 10) Cloud Painter -->
      <article class="feature-card" aria-labelledby="cloud-title">
        <h3 id="cloud-title">🌟 The Cloud Painter</h3>
        <div class="story-layout">
          <div class="story-content">
            <p>Mira painted clouds in bright colors each morning. People laughed — until drought hit the town. Mira kept painting and one evening gentle rain fell, reviving crops and hope. The villagers realized Mira’s daily optimism had helped bring back life.</p>
            <p>They began to wait each day for her paintings as a reminder that optimism and small daily acts can change a community.</p>
          </div>

          <aside class="moral" aria-label="cloud-moral">
            <h4>Conclusion / Moral</h4>
            <p>Small, consistent acts of optimism can ripple out and change the world.</p>
          </aside>
        </div>
      </article>

    </div> <!-- /features-container -->

    <!-- Logout (same styling and placement) -->
    <a class="logout-btn" href="dashboard/logout.php">Logout</a>

  </main>

<script>
/* Daily quotes — diet/meditation-style but hope-specific */
const quotes = [
  " 🌟 Hope is a steady flame tended by small hands.",
  "When days feel heavy, remember that even the smallest step moves you forward. 🐾 ",
  " 🌟 You are not alone — stories, hands and voices surround you 🌟.",
  " 🌈 Light arrives in many forms; keep your window open.",
  "Gentle persistence is its own kind of bravery. 🐾",
  "Small acts of courage gather into real momentum. 🌈"
];

function showQuote(){
   const index = Math.floor(Math.random() * quotes.length);
   document.getElementById('dailyQuote').innerText = quotes[index];
}
showQuote();
</script>
</body>
</html>
