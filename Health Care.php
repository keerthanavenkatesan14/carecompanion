<?php
session_start();
// accept either session key used across your files
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest');
// Uncomment to force-login:
// if (!isset($_SESSION['user_name']) && !isset($_SESSION['username'])) { header("Location: login.html"); exit(); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Health Care — Tips for Cancer Patients — Care Companion</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

<style>
/* ---------- Reset & base ---------- */
*{box-sizing:border-box}
html,body{height:100%;margin:0}
body{
  font-family:"Poppins",sans-serif;
  background:#0a0a0a;
  color:#fff;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  line-height:1.45;
}

/* ---------- Header (same glowing look) ---------- */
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

/* ---------- Daily quote box ---------- */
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

/* ---------- Page main container ---------- */
.container{
  width:94%;
  max-width:1200px;
  margin:26px auto;
}

/* small informational note */
.note{
  background:rgba(255,255,255,0.02);
  color:#d8d8d8;
  padding:12px 14px;
  border-radius:10px;
  margin-bottom:18px;
  border:1px solid rgba(255,255,255,0.02);
}

/* ---------- Features grid (3 / 2 / 1 cols) ---------- */
.features-container{
  display:grid;
  grid-template-columns: repeat(3, 1fr);
  gap:24px;
  align-items:stretch;
}

/* Feature card (glow & sheen like your other pages) */
.feature-card{
  position:relative;
  overflow:hidden;
  background: rgba(25,25,25,0.95);
  padding:18px;
  border-radius:14px;
  color:#fff;
  text-decoration:none;
  transition: transform .18s ease, box-shadow .18s ease;
  box-shadow: inset 0 0 12px rgba(0,255,224,0.3);
  display:flex;
  flex-direction:column;
  min-height:200px;
}
.feature-card::before{
  content:"";
  position:absolute;
  inset:0;
  border-radius:14px;
  pointer-events:none;
  box-shadow: 0 0 28px rgba(255,0,255,0.06), 0 0 44px rgba(0,255,255,0.03) inset;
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
  opacity:0.25;
  pointer-events:none;
  animation: shine 4.5s linear infinite;
}
@keyframes shine{0%{transform:translateX(-120%) rotate(25deg)}100%{transform:translateX(220%) rotate(25deg)}}
.feature-card:hover{
  transform: translateY(-6px);
  box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff;
}

/* title name on card */
.feature-card h3{
  margin:0 0 10px 0;
  color:#ff00ff;
  font-size:1rem;
}

/* image */
.feature-card img{
  width:100%;
  height:160px;
  object-fit:cover;
  border-radius:10px;
  margin-bottom:10px;
  border:1px solid rgba(255,255,255,0.03);
}

/* description: multiple small lines */
.feature-card p{
  margin:0;
  color:#dcdcdc;
  font-size:0.95rem;
  line-height:1.45;
  text-align:justify;
  /* allow cards to stretch with content */
}

/* make the cards visually balanced: badge area stays bottom if content is short */
.card-footer{
  margin-top:12px;
  font-size:0.9rem;
  color:#bfeff0;
  font-weight:600;
}

/* subtle responsive adjustments */
@media (max-width: 1024px){
  .features-container{ grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 600px){
  .header{ padding:14px 12px; justify-content:center; text-align:center }
  .header h2{ text-align:center }
  .quote-box{ width:100%; margin-top:8px }
  .features-container{ grid-template-columns: 1fr; gap:16px; }
  .feature-card img{ height:180px; }
}

.logout-btn {
  display: block;
  width: fit-content;       /* auto size */
  margin: 40px auto 80px;   /* ⬅ extra space at bottom */
  padding: 12px 40px;
  border-radius: 14px;
  background: rgba(25,25,25,0.95);
  color: #fff;
  text-align: center;
  font-weight: 600;
  text-decoration: none;
  font-size: 16px;
  box-shadow: 0 0 18px #ff00ff, 0 0 30px #00ffff;
  transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.logout-btn:hover { 
  transform: translateY(-6px); 
  box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff;
}

</style>
</head>
<body>

  <div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
    <div class="quote-box" id="dailyQuote" role="button" tabindex="0">Click for Daily Motivation 🌟</div>
  </div>

  <main class="container" role="main">
    <div class="note">
      Health Care — simple, easy-to-follow supportive tips for people going through cancer treatment. This page is informational and not a substitute for medical advice. Always confirm changes in diet, exercise or supplements with your clinical team.
    </div>

    <div class="features-container">

      <!-- Tip 1 -->
      <article class="feature-card">
        <h3>1. Stay Hydrated</h3>
        <img src="images/health1.jpg" alt="Glass of water" onerror="this.style.display='none'">
        <p>Keep drinking water regularly throughout the day — small sips if large amounts are hard. Aim for even hydration to support kidney function, digestion and to reduce constipation associated with some treatments. If you have nausea, try cold clear fluids, oral rehydration solutions or follow clinic advice.</p>
        <div class="card-footer">What to do: sip often; benefits: energy & digestion support.</div>
      </article>

      <!-- Tip 2 -->
      <article class="feature-card">
        <h3>2. Choose Nutrient-dense Meals</h3>
        <img src="images/health2.jpg" alt="Colorful vegetables" onerror="this.style.display='none'">
        <p>Include a variety of colorful vegetables, fruits and whole grains to cover vitamins and minerals. A balanced, nutrient-dense plate helps maintain strength and supports healing during and after treatment. Try small portions of veggies in smoothies or soups when appetite is low.</p>
        <div class="card-footer">What to do: add colors to meals; benefits: better recovery & energy.</div>
      </article>

      <!-- Tip 3 -->
      <article class="feature-card">
        <h3>3. Prioritize Protein</h3>
        <img src="images/health3.jpg" alt="Protein-rich foods" onerror="this.style.display='none'">
        <p>Protein helps rebuild tissues and maintain weight — include lean meats, eggs, dairy, beans or tofu. If solid foods are difficult, try protein shakes or yogurt as advised by a dietitian. Maintaining protein intake can reduce muscle loss and help recovery from surgery or treatment.</p>
        <div class="card-footer">What to do: add protein to each meal; benefits: tissue repair & strength.</div>
      </article>

      <!-- Tip 4 -->
      <article class="feature-card">
        <h3>4. Small, Frequent Meals</h3>
        <img src="images/health4.jpg" alt="Small meals" onerror="this.style.display='none'">
        <p>When appetite is poor or nausea occurs, eating 5–6 small meals can be easier than three large ones. Snacks like nuts, yogurt, or smoothies keep calories up without overwhelming the stomach. Frequent small meals help keep energy steady and prevent long hungry spells.</p>
        <div class="card-footer">What to do: eat more often in small amounts; benefits: stable energy & reduced nausea.</div>
      </article>

      <!-- Tip 5 -->
      <article class="feature-card">
        <h3>5. Gentle Physical Activity</h3>
        <img src="images/health5.jpg" alt="Gentle exercise" onerror="this.style.display='none'">
        <p>Light daily activity such as short walks, gentle yoga or stretching can reduce fatigue and improve mood. Start slowly and increase as tolerated — physiotherapists or exercise specialists can make individual plans. Activity supports circulation, appetite and emotional wellbeing.</p>
        <div class="card-footer">What to do: walk or stretch daily; benefits: less fatigue & better mood.</div>
      </article>

      <!-- Tip 6 -->
      <article class="feature-card">
        <h3>6. Pace Yourself & Manage Fatigue</h3>
        <img src="images/health6.jpg" alt="Resting on couch" onerror="this.style.display='none'">
        <p>Balance activity and rest — conserve energy for important tasks and accept rest when needed. Short naps and delegating chores can help maintain function without overexertion. Prioritization and planning help reduce frustrating energy crashes.</p>
        <div class="card-footer">What to do: plan tasks, rest when needed; benefits: steady energy & better recovery.</div>
      </article>

      <!-- Tip 7 -->
      <article class="feature-card">
        <h3>7. Oral Care (Mouth Health)</h3>
        <img src="images/health7.jpg" alt="Oral care" onerror="this.style.display='none'">
        <p>Good oral hygiene reduces the risk of mouth sores and infection — use a soft toothbrush, gentle toothpaste and rinse with a saline or baking-soda rinse as recommended. Tell your team about mouth pain or ulcers prompt to get treatments that ease symptoms and maintain eating comfort.</p>
        <div class="card-footer">What to do: gentle brushing and rinses; benefits: lower infection risk & comfort.</div>
      </article>

      <!-- Tip 8 -->
      <article class="feature-card">
        <h3>8. Skin Care (Radiation / Chemo-sensitive skin)</h3>
        <img src="images/health8.jpg" alt="Skin moisturizer" onerror="this.style.display='none'">
        <p>Use mild, fragrance-free moisturizers and avoid hot water or harsh scrubs in treatment areas. For radiation, follow the radiation nurse’s guidance about creams and sun avoidance. Good skin care reduces irritation and discomfort and helps the skin heal.</p>
        <div class="card-footer">What to do: gentle moisturizers; benefits: reduce dermatitis & irritation.</div>
      </article>

      <!-- Tip 9 -->
      <article class="feature-card">
        <h3>9. Nausea & Vomiting Control</h3>
        <img src="images/health9.jpg" alt="Ginger tea" onerror="this.style.display='none'">
        <p>Follow anti-nausea medicine schedules, try ginger, peppermint or small dry snacks, and eat bland foods when needed. Managing nausea helps keep you nourished and hydrated — consult your care team for best options and timing of medications.</p>
        <div class="card-footer">What to do: take anti-nausea meds as prescribed; benefits: maintain nutrition & comfort.</div>
      </article>

      <!-- Tip 10 -->
      <article class="feature-card">
        <h3>10. Coping with Taste Changes</h3>
        <img src="images/health10.jpg" alt="Taste changes tips" onerror="this.style.display='none'">
        <p>Taste can change during treatment — try tart or citrus flavors, use marinades, or choose cold foods which sometimes taste better. Experiment safely (avoid raw risky items if immunosuppressed) and let a dietitian suggest alternatives to keep variety and appetite.</p>
        <div class="card-footer">What to do: experiment with flavors; benefits: better appetite & nutrition.</div>
      </article>

      <!-- Tip 11 -->
      <article class="feature-card">
        <h3>11. Constipation & Digestive Care</h3>
        <img src="images/health11.jpg" alt="High-fiber food" onerror="this.style.display='none'">
        <p>Drink fluids, eat fiber-rich foods if recommended, and use stool softeners as directed. Some medicines cause constipation — talk to your team about safe treatments. Regular bowel care reduces discomfort and prevents complications.</p>
        <div class="card-footer">What to do: hydrate and follow bowel plan; benefits: comfort & regularity.</div>
      </article>

      <!-- Tip 12 -->
      <article class="feature-card">
        <h3>12. Prevent Infections (Hand Hygiene & Food Safety)</h3>
        <img src="images/health12.jpg" alt="Hand washing" onerror="this.style.display='none'">
        <p>Wash hands often, avoid close contact with sick people, and practice safe food handling (avoid raw/undercooked items when advised). People on chemotherapy have higher infection risk — call your team if you get a fever or signs of infection. Small habits limit exposure and protect recovery.</p>
        <div class="card-footer">What to do: frequent handwashing; benefits: lower infection risk.</div>
      </article>

      <!-- Tip 13 -->
      <article class="feature-card">
        <h3>13. Vaccinations & Seasonal Shots</h3>
        <img src="images/health13.jpg" alt="Vaccination" onerror="this.style.display='none'">
        <p>Seasonal vaccines (influenza, COVID as advised) can reduce serious respiratory illness — check with your oncology team for timing. Some live vaccines are not recommended during immunosuppression, so always confirm with clinicians. Vaccines protect you and those around you.</p>
        <div class="card-footer">What to do: ask your team about vaccines; benefits: prevent infections.</div>
      </article>

      <!-- Tip 14 -->
      <article class="feature-card">
        <h3>14. Pain Management & Comfort</h3>
        <img src="images/health14.jpg" alt="Pain relief" onerror="this.style.display='none'">
        <p>Report pain early — effective pain control improves quality of life and activity levels. Use medications and non-drug methods such as heat/cold packs, gentle movement, or massage as advised. Regularly review pain control with your team for safe dosing and adjustments.</p>
        <div class="card-footer">What to do: report pain early; benefits: better sleep & function.</div>
      </article>

      <!-- Tip 15 -->
      <article class="feature-card">
        <h3>15. Emotional Support & Counseling</h3>
        <img src="images/health15.jpg" alt="Counseling support" onerror="this.style.display='none'">
        <p>Emotional care matters — counseling, peer groups or spiritual care can reduce anxiety and isolation. Many centers offer psycho-oncology, social work, or support groups to navigate practical and emotional concerns. Seeking help is a strength and supports overall wellbeing.</p>
        <div class="card-footer">What to do: reach out for counseling; benefits: reduced distress & coping tools.</div>
      </article>

      <!-- Tip 16 -->
      <article class="feature-card">
        <h3>16. Sleep Hygiene</h3>
        <img src="images/health16.jpg" alt="Sleep tips" onerror="this.style.display='none'">
        <p>Keep a regular sleep schedule, reduce screens before bed and create a calm sleep environment. Restorative sleep supports immune function and recovery. If sleep is disrupted, discuss strategies or medications with your care team.</p>
        <div class="card-footer">What to do: regular bedtime routine; benefits: better healing & mood.</div>
      </article>

      <!-- Tip 17 -->
      <article class="feature-card">
        <h3>17. Stop Smoking</h3>
        <img src="images/health17.jpg" alt="No smoking" onerror="this.style.display='none'">
        <p>If you smoke, quitting improves treatment efficacy and healing and reduces complications. Your team can provide resources, medications and counselling to quit. Even cutting back before procedures or radiation can improve outcomes.</p>
        <div class="card-footer">What to do: ask for quit support; benefits: fewer complications & better healing.</div>
      </article>

      <!-- Tip 18 -->
      <article class="feature-card">
        <h3>18. Limit Alcohol</h3>
        <img src="images/health18.jpg" alt="Limit alcohol" onerror="this.style.display='none'">
        <p>Avoid or limit alcohol while on treatment and when advised by your team — alcohol can worsen side effects, interact with medications and impair sleep. Discuss safe limits with your clinician and consider temporary abstinence during active treatment phases.</p>
        <div class="card-footer">What to do: reduce or avoid alcohol; benefits: fewer interactions & better recovery.</div>
      </article>

      <!-- Tip 19 -->
      <article class="feature-card">
        <h3>19. Sun & Skin Protection</h3>
        <img src="images/health19.jpg" alt="Sun protection" onerror="this.style.display='none'">
        <p>Radiation and some drugs increase sun sensitivity — use broad-spectrum sunscreen, hats and protective clothing. Avoid prolonged midday sun and follow skin guidance from your care team. Good protection reduces burns and long-term skin damage.</p>
        <div class="card-footer">What to do: sun protection daily; benefits: lower skin damage risk.</div>
      </article>

      <!-- Tip 20 -->
      <article class="feature-card">
        <h3>20. Mouth Sores Management</h3>
        <img src="images/health20.jpg" alt="Mouth care" onerror="this.style.display='none'">
        <p>If you develop mouth sores, use gentle rinses (salt/soda), avoid spicy or acidic foods and follow oral-care prescriptions to reduce pain. Local treatments and topical agents can help — ask your team for options to keep eating and speaking comfortably.</p>
        <div class="card-footer">What to do: gentle rinses & soft foods; benefits: reduced pain & better nutrition.</div>
      </article>

      <!-- Tip 21 -->
      <article class="feature-card">
        <h3>21. Lymphedema Precautions</h3>
        <img src="images/health21.jpg" alt="Lymphedema care" onerror="this.style.display='none'">
        <p>After surgery or lymph node removal, follow guidance to prevent swelling: avoid heavy lifting, watch for cuts, and consider compression if advised. Early physiotherapy and self-care reduce long-term swelling. Report persistent swelling to a clinician for assessment.</p>
        <div class="card-footer">What to do: follow lymphedema advice; benefits: less swelling & better mobility.</div>
      </article>

      <!-- Tip 22 -->
      <article class="feature-card">
        <h3>22. Medication Adherence</h3>
        <img src="images/health22.jpg" alt="Pill organizer" onerror="this.style.display='none'">
        <p>Take medicines exactly as prescribed — use pillboxes, alarms or apps to avoid missed doses. Correct timing preserves effectiveness and reduces side effects. Bring an updated medication list to each appointment to avoid interactions.</p>
        <div class="card-footer">What to do: use reminders; benefits: safer treatment & better outcomes.</div>
      </article>

      <!-- Tip 23 -->
      <article class="feature-card">
        <h3>23. Check Supplements with Your Team</h3>
        <img src="images/health23.jpg" alt="Supplements" onerror="this.style.display='none'">
        <p>Some vitamins, herbs or supplements can interfere with treatment — always discuss supplements before starting them. A dietitian can advise whether supplements are needed based on diet and bloodwork. Safety first keeps treatments effective.</p>
        <div class="card-footer">What to do: ask before supplementing; benefits: avoid interactions & support nutrition.</div>
      </article>

      <!-- Tip 24 -->
      <article class="feature-card">
        <h3>24. Prehabilitation & Strength Work</h3>
        <img src="images/health24.jpg" alt="Light strength exercise" onerror="this.style.display='none'">
        <p>Before surgery or major treatments, gentle strength and mobility work can improve recovery and reduce complications. Physiotherapists can design safe programs tailored to ability and treatment plan. Stronger muscles help with daily activities and recovery speed.</p>
        <div class="card-footer">What to do: guided light strength; benefits: faster recovery & better function.</div>
      </article>

      <!-- Tip 25 -->
      <article class="feature-card">
        <h3>25. Hydration During Treatment</h3>
        <img src="images/health25.jpg" alt="Hydration during chemo" onerror="this.style.display='none'">
        <p>Clinics often give instructions for fluids before/after some treatments — follow them carefully and ask about oral rehydration if vomiting. Staying hydrated helps kidneys process medications and reduces side effects like dizziness and constipation.</p>
        <div class="card-footer">What to do: follow clinic hydration guidance; benefits: better tolerance of treatment.</div>
      </article>

      <!-- Tip 26 -->
      <article class="feature-card">
        <h3>26. Dental Check Before Treatment</h3>
        <img src="images/health26.jpg" alt="Dental check" onerror="this.style.display='none'">
        <p>Getting dental issues treated before chemotherapy or radiation reduces the risk of infections while immunosuppressed. Ask for a dental clearance if recommended — good dental health protects nutrition and reduces complications.</p>
        <div class="card-footer">What to do: see dentist pre-treatment; benefits: fewer dental complications.</div>
      </article>

      <!-- Tip 27 -->
      <article class="feature-card">
        <h3>27. Nail & Skin Care During Chemo</h3>
        <img src="images/health27.jpg" alt="Nail care" onerror="this.style.display='none'">
        <p>Certain chemo drugs affect nails and skin — keep nails trimmed, moisturize, and avoid abrasive treatments. If nails become painful or infected, report to your clinic for advice. Simple care reduces discomfort and risk of infection.</p>
        <div class="card-footer">What to do: gentle care; benefits: less pain & infection risk.</div>
      </article>

      <!-- Tip 28 -->
      <article class="feature-card">
        <h3>28. Track Symptoms & Report Fever</h3>
        <img src="images/health28.jpg" alt="Symptom tracking" onerror="this.style.display='none'">
        <p>Keep a daily log of symptoms, weight and temperature. Fever during chemotherapy can be an emergency — contact your oncology team promptly for any temperature changes or new concerning signs. Early reporting speeds treatment adjustments and safety.</p>
        <div class="card-footer">What to do: monitor & call for fever; benefits: rapid care & safety.</div>
      </article>

      <!-- Tip 29 -->
      <article class="feature-card">
        <h3>29. Use Support Groups & Community</h3>
        <img src="images/health29.jpg" alt="Support group" onerror="this.style.display='none'">
        <p>Joining a support group or online community can reduce loneliness and provide practical tips from people with similar experiences. Social connection improves mood and coping, and groups often share helpful resources and local services.</p>
        <div class="card-footer">What to do: seek groups; benefits: emotional support & practical tips.</div>
      </article>

      <!-- Tip 30 -->
      <article class="feature-card">
        <h3>30. Advance Care Planning & Documentation</h3>
        <img src="images/health30.jpg" alt="Planning documents" onerror="this.style.display='none'">
        <p>It helps to document your wishes, appoint a medical power of attorney and organize important medical information. Advance planning reduces stress for you and your family and ensures your preferences are known if you cannot speak for yourself.</p>
        <div class="card-footer">What to do: document wishes; benefits: peace of mind & clarity for care.</div>
      </article>

    </div> <!-- /features-container -->
  </main>

  <a class="logout-btn" href="dashboard/logout.php">Logout</a>

<script>
/* ---------- Daily quote behavior: deterministic initial + random different on click ---------- */
const quotes = [
  "Small daily steps matter — one day at a time.🌈",
  "You are not alone — reach out and let others help.🐾",
  "Gentle care + patience = better resilience.🌟",
  "Focus on what you can do today — that’s progress.💪",
  "Breathe, rest, and allow small wins to add up.🐾"
];
const quoteBox = document.getElementById('dailyQuote');

function setInitialQuote(){
  const idx = new Date().getDate() % quotes.length;
  quoteBox.innerText = quotes[idx];
}
function changeToDifferentQuote(){
  const current = quoteBox.innerText || "";
  let tries = 0;
  let candidate = current;
  while(candidate === current && tries < 10){
    candidate = quotes[Math.floor(Math.random()*quotes.length)];
    tries++;
  }
  quoteBox.innerText = candidate;
}
quoteBox.addEventListener('click', changeToDifferentQuote);
quoteBox.addEventListener('keydown', (e) => { if(e.key==='Enter' || e.key===' ') { e.preventDefault(); changeToDifferentQuote(); }});
setInitialQuote();
</script>

</body>
</html>
