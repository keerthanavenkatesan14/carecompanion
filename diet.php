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
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Diet - Care Companion</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    /* --- Base --- */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; }
    body {
        font-family: 'Poppins', sans-serif;
        background: #0a0a0a;
        color: #ffffff;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        overflow-x: hidden;
        line-height: 1.45;
    }

    /* --- Header (same look as dashboard/meditation) --- */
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

    /* --- Quote box (same place & style) --- */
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

    /* --- Main container & note --- */
    .main {
        width: 94%;
        max-width: 1400px;
        margin: 20px auto 40px auto;
        padding: 0 16px;
    }
    .note {
        color: #cfcfcf;
        background: rgba(255,255,255,0.02);
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 18px;
        border: 1px solid rgba(255,255,255,0.02);
    }

    /* --- Grid (auto-fit for equal spacing) --- */
    .features-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 22px;
        padding: 0 6px 10px 6px;
        width: 100%;
        align-items: stretch;
        min-height: calc(100vh - 260px); /* stretches grid area to fill page */
    }

    /* --- Feature (card) - same glow/shine as meditation --- */
    .feature-card {
        position: relative;
        overflow: hidden;
        background: rgba(25,25,25,0.95);
        padding: 18px;
        border-radius: 14px;
        color: #fff;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: inset 0 0 12px rgba(0,255,224,0.3);
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }
    .feature-card::before {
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
        opacity: 0.22;
        pointer-events: none;
        animation: shine 4.5s linear infinite;
    }
    @keyframes shine { 0% { transform: translateX(-120%) rotate(25deg); } 100% { transform: translateX(220%) rotate(25deg); } }

    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff;
    }

    /* --- Content inside card --- */
    .feature-card h3 {
        margin: 0 0 10px 0;
        color: #ff00ff;
        font-size: 1.05rem;
        text-align: center;
    }
    .food-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 12px;
        background: #111;
        border: 1px solid rgba(255,255,255,0.03);
        transition: transform 0.25s ease;
    }
    .feature-card:hover .food-img { transform: scale(1.04); }

    .feature-card p {
        margin: 6px 0;
        font-size: 0.92rem;
        color: #d0d0d0;
        line-height: 1.35;
        text-align: left;
    }

    /* --- Logout button (same as others) --- */
    .logout-btn {
        display: block;
        width: 220px;
        max-width: 80%;
        padding: 14px;
        margin: 18px auto 60px auto;
        background: rgba(25,25,25,0.95);
        border-radius: 14px;
        color: #fff;
        text-decoration: none;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 0 18px #ff00ff, 0 0 30px #00ffff;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .logout-btn:hover { transform: translateY(-6px); box-shadow: 0 0 28px #ff00ff, 0 0 46px #00ffff; }

    /* --- Responsive adjustments --- */
    @media (max-width: 1024px) and (min-width: 481px) {
        .header { padding: 18px 26px; }
        .header h2 { font-size: clamp(1.35rem, 1rem + 2.0vw, 1.8rem); }
        .features-container { gap: 18px; padding: 0 12px; min-height: calc(100vh - 300px); }
    }
    @media (max-width: 480px) {
        .header { padding: 14px 12px; justify-content: center; text-align: center; }
        .header h2 { font-size: 1.4rem; width: 100%; text-align: center; }
        .quote-box { width: 100%; margin-top: 8px; }
        .features-container { grid-template-columns: 1fr; gap: 14px; padding: 0 10px; min-height: calc(100vh - 360px); }
        .food-img { height: 150px; }
    }
</style>
</head>
<body>
    <div class="header">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
        <div class="quote-box" id="dailyQuote" onclick="showQuote()">Click for Daily Nutrition Motivation 🌟</div>
    </div>

    <main class="main">
        <div class="note">
            Note: these diet suggestions are general and meant to highlight foods often recommended for nutritional support. Always consult your healthcare or nutrition team for personalized guidance during treatment or recovery.
        </div>

        <div class="features-container">
            <!-- 1 -->
            <div class="feature-card">
                <h3>Spinach</h3>
                <img class="food-img" src="images/spinach.jpg" alt="Spinach">
                <p>1. Plant protein source with low fat and modest carbs.</p>
                <p>2. High in iron, folate and vitamins A, C and K.</p>
                <p>3. Contains antioxidants (lutein, beta-carotene) for cell support.</p>
                <p>4. Supports gentle blood and immune health when combined with vitamin C foods.</p>
                <p>5. Cooked spinach is easier to digest and nutrient-dense.</p>
                <p>6. Add to soups, smoothies, or lightly sautéed with olive oil.</p>
                <p>7. Use cushions or chop finely if raw leaves feel heavy for digestion.</p>
            </div>

            <!-- 2 -->
            <div class="feature-card">
                <h3>Broccoli</h3>
                <img class="food-img" src="images/broccoli.jpg" alt="Broccoli">
                <p>1. Good plant protein with fiber and low fat.</p>
                <p>2. Rich in vitamin C, K and sulforaphane-like compounds.</p>
                <p>3. Antioxidant properties support detox processes.</p>
                <p>4. Steamed or lightly cooked retains most nutrients.</p>
                <p>5. Fiber supports gut health and regularity.</p>
                <p>6. Pair with a drizzle of olive oil for better vitamin absorption.</p>
                <p>7. Add to salads, stir-fries or blended soups.</p>
            </div>

            <!-- 3 -->
            <div class="feature-card">
                <h3>Garlic</h3>
                <img class="food-img" src="images/garlic.jpg" alt="Garlic">
                <p>1. Minimal macronutrients but rich in bioactive compounds.</p>
                <p>2. Contains allicin and sulfur compounds with antioxidant activity.</p>
                <p>3. Supports immune health and adds flavor without calories.</p>
                <p>4. Lightly cooked or crushed raw depending on tolerance.</p>
                <p>5. Use sparingly if on blood-thinning medication (consult provider).</p>
                <p>6. Great in sauces, dressings and roasted vegetables.</p>
                <p>7. Helps increase palatability of nutritious meals.</p>
            </div>

            <!-- 4 -->
            <div class="feature-card">
                <h3>Turmeric (Curcumin)</h3>
                <img class="food-img" src="images/turmeric.jpg" alt="Turmeric">
                <p>1. Used as spice; low in macros, rich in curcumin.</p>
                <p>2. Anti-inflammatory antioxidant properties when used regularly.</p>
                <p>3. Absorption improved with black pepper and healthy fat.</p>
                <p>4. Add to soups, stews, golden milk or dressings.</p>
                <p>5. Start with small amounts and monitor tolerance.</p>
                <p>6. Discuss with care team if taking medications.</p>
                <p>7. Great for gentle flavoring and anti-inflammatory support.</p>
            </div>

            <!-- 5 -->
            <div class="feature-card">
                <h3>Ginger</h3>
                <img class="food-img" src="images/ginger.jpg" alt="Ginger">
                <p>1. Low macronutrient content; rich in gingerols.</p>
                <p>2. Helps reduce nausea and supports digestion.</p>
                <p>3. Anti-inflammatory and soothing for the gut.</p>
                <p>4. Use as tea, grated in food, or blended into smoothies.</p>
                <p>5. Gentle circulation support and pleasant warmth.</p>
                <p>6. Use fresh or powdered based on preference.</p>
                <p>7. Consult provider if on blood-thinning medication.</p>
            </div>

            <!-- 6 -->
            <div class="feature-card">
                <h3>Berries (Blueberries / Strawberries)</h3>
                <img class="food-img" src="images/berries.jpg" alt="Berries">
                <p>1. Low-calorie carbs with fiber and natural sweetness.</p>
                <p>2. Rich in anthocyanins and vitamin C (potent antioxidants).</p>
                <p>3. Supports cellular protection and cognitive health.</p>
                <p>4. Easy to eat fresh or frozen—great in yogurt/smoothies.</p>
                <p>5. Combine with protein for balanced snacks.</p>
                <p>6. Helps satisfy sweet cravings healthily.</p>
                <p>7. Prefer no-added-sugar options for maximum benefit.</p>
            </div>

            <!-- 7 -->
            <div class="feature-card">
                <h3>Tomatoes</h3>
                <img class="food-img" src="images/tomato.jpg" alt="Tomato">
                <p>1. Modest carbs with low fat and small protein.</p>
                <p>2. High in lycopene and vitamin C—antioxidant support.</p>
                <p>3. Lycopene better absorbed when cooked with a little fat.</p>
                <p>4. Use in sauces, soups, and roasted dishes for flavor.</p>
                <p>5. Supports heart and cellular health as part of varied diet.</p>
                <p>6. Pair with olive oil to boost nutrient uptake.</p>
                <p>7. Choose cooked or fresh based on tolerance and taste.</p>
            </div>

            <!-- 8 -->
            <div class="feature-card">
                <h3>Salmon (Fatty Fish)</h3>
                <img class="food-img" src="images/salmon.jpg" alt="Salmon">
                <p>1. High-quality complete protein with healthy omega-3 fats.</p>
                <p>2. Omega-3s help support inflammation balance and heart health.</p>
                <p>3. Source of vitamin D and B vitamins for energy and repair.</p>
                <p>4. Prefer baked, grilled or steamed preparations.</p>
                <p>5. Choose low-mercury varieties and moderate portions.</p>
                <p>6. Pair with vegetables and whole grains for balanced meals.</p>
                <p>7. Check with care team regarding fish intake if needed.</p>
            </div>

            <!-- 9 -->
            <div class="feature-card">
                <h3>Lentils & Legumes</h3>
                <img class="food-img" src="images/lentils.jpg" alt="Lentils">
                <p>1. Excellent plant protein with complex carbs and fiber.</p>
                <p>2. Good source of iron, folate and steady energy.</p>
                <p>3. Supports gut health and satiety through fiber.</p>
                <p>4. Cook thoroughly and blend if digestion is sensitive.</p>
                <p>5. Use in soups, stews, salads or purees for variety.</p>
                <p>6. Pair with vitamin C sources to improve iron absorption.</p>
                <p>7. Start small if legumes are new to the diet.</p>
            </div>

            <!-- 10 -->
            <div class="feature-card">
                <h3>Nuts & Seeds (Almonds, Flax, Chia)</h3>
                <img class="food-img" src="images/nuts_seeds.jpg" alt="Nuts and Seeds">
                <p>1. Concentrated healthy fats, plant protein and fiber.</p>
                <p>2. Flax & chia provide plant omega-3s; almonds offer vitamin E.</p>
                <p>3. Support heart health, satiety and nutrient density.</p>
                <p>4. Grind flax or chia for better digestion and absorption.</p>
                <p>5. Add to yogurt, porridge, or smoothies for easy use.</p>
                <p>6. Watch portion sizes as they are calorie-dense.</p>
                <p>7. Choose unsalted, minimally processed options.</p>
            </div>

            <!-- 11 -->
            <div class="feature-card">
                <h3>Sweet Potato</h3>
                <img class="food-img" src="images/sweet_potato.jpg" alt="Sweet Potato">
                <p>1. Complex carbohydrates with fiber, low fat and vitamins.</p>
                <p>2. Rich in beta-carotene (provitamin A), vitamin C and potassium.</p>
                <p>3. Supports energy, skin health and immune function.</p>
                <p>4. Bake, boil or mash for gentle digestion.</p>
                <p>5. Pair with protein and fats for balanced meals.</p>
                <p>6. Helps satisfy natural sweetness without refined sugar.</p>
                <p>7. Rotate with other root vegetables for variety.</p>
            </div>

            <!-- 12 -->
            <div class="feature-card">
                <h3>Kale</h3>
                <img class="food-img" src="images/kale.jpg" alt="Kale">
                <p>1. Low calorie greens with modest plant protein.</p>
                <p>2. High in vitamins A, C, K and antioxidants.</p>
                <p>3. Supports detox pathways and micronutrient density.</p>
                <p>4. Massage raw or lightly cook to improve digestibility.</p>
                <p>5. Add to smoothies, soups or sautés with olive oil.</p>
                <p>6. Pair with vitamin C foods for better iron uptake.</p>
                <p>7. Consult if you have thyroid concerns before large amounts.</p>
            </div>

            <!-- 13 -->
            <div class="feature-card">
                <h3>Green Tea</h3>
                <img class="food-img" src="images/green_tea.jpg" alt="Green Tea">
                <p>1. Very low calories; main benefit from catechins (EGCG).</p>
                <p>2. Antioxidant support and gentle metabolic boost.</p>
                <p>3. Sip warm as a hydrating, soothing beverage.</p>
                <p>4. Limit intake if caffeine-sensitive or advised by provider.</p>
                <p>5. Prefer freshly brewed, unsweetened versions.</p>
                <p>6. Can replace sugary drinks for healthier hydration.</p>
                <p>7. Discuss quantity with healthcare team if needed.</p>
            </div>

            <!-- 14 -->
            <div class="feature-card">
                <h3>Yogurt (Probiotic)</h3>
                <img class="food-img" src="images/yogurt.jpg" alt="Yogurt">
                <p>1. Good source of protein, carbs (lactose) and fats if full-fat.</p>
                <p>2. Contains live cultures that support gut microbiome.</p>
                <p>3. Can aid digestion and tolerance to other foods.</p>
                <p>4. Choose plain, low-sugar varieties and add fruit/nuts.</p>
                <p>5. Consider lactose-free options if dairy-sensitive.</p>
                <p>6. Useful as snack, dip base, or smoothie ingredient.</p>
                <p>7. Check with care team about dairy if needed.</p>
            </div>

            <!-- 15 -->
            <div class="feature-card">
                <h3>Extra Virgin Olive Oil</h3>
                <img class="food-img" src="images/olive_oil.jpg" alt="Olive Oil">
                <p>1. Source of monounsaturated fats; negligible protein/carbs.</p>
                <p>2. High in polyphenols—antioxidant activity.</p>
                <p>3. Aids absorption of fat-soluble vitamins from vegetables.</p>
                <p>4. Use as dressing or low-medium heat cooking oil.</p>
                <p>5. Adds calories—use moderately for energy needs.</p>
                <p>6. Prefer extra virgin for higher antioxidant content.</p>
                <p>7. Store in a cool dark place to preserve quality.</p>
            </div>

            <!-- 16 -->
            <div class="feature-card">
                <h3>Carrots</h3>
                <img class="food-img" src="images/carrots.jpg" alt="Carrots">
                <p>1. Complex carbs with fiber, low fat and small protein.</p>
                <p>2. Rich in beta-carotene for vision and immune support.</p>
                <p>3. Supports skin and cellular health when included in diet.</p>
                <p>4. Cooked carrots increase carotenoid availability.</p>
                <p>5. Great in soups, purees, or as crunchy snacks with dip.</p>
                <p>6. Pair with healthy fats for better vitamin absorption.</p>
                <p>7. Include a range of colored vegetables for variety.</p>
            </div>

            <!-- 17 -->
            <div class="feature-card">
                <h3>Mushrooms (Shiita ke / Maitake)</h3>
                <img class="food-img" src="images/mushrooms.jpg" alt="Mushrooms">
                <p>1. Low calories, small protein and carb content.</p>
                <p>2. Provide B vitamins, selenium and unique bioactives.</p>
                <p>3. May support immune health—eat cooked for digestibility.</p>
                <p>4. Add to stews, stir-fries and grain bowls for flavor.</p>
                <p>5. Choose fresh varieties and cook thoroughly.</p>
                <p>6. If on immune-modulating medicines, consult provider.</p>
                <p>7. Use as a meaty texture alternative in many dishes.</p>
            </div>

            <!-- 18 -->
            <div class="feature-card">
                <h3>Citrus Fruits (Oranges / Lemons)</h3>
                <img class="food-img" src="images/citrus.jpg" alt="Citrus">
                <p>1. Provide vitamin C and natural carbs with fiber.</p>
                <p>2. Vitamin C supports immunity and iron absorption.</p>
                <p>3. Hydrating and refreshing snack or flavor enhancer.</p>
                <p>4. Prefer whole fruit for fiber instead of sugary juices.</p>
                <p>5. Pair with protein (nuts, yogurt) for balance.</p>
                <p>6. Avoid excess acidity on sensitive stomachs—observe tolerance.</p>
                <p>7. Excellent source of antioxidants and hydration.</p>
            </div>

            <!-- 19 -->
            <div class="feature-card">
                <h3>Whole Grains (Brown Rice, Quinoa, Oats)</h3>
                <img class="food-img" src="images/whole_grains.jpg" alt="Whole Grains">
                <p>1. Complex carbs with fiber and some protein.</p>
                <p>2. Provide B vitamins, iron and magnesium for energy.</p>
                <p>3. Support steady blood sugar and digestive health.</p>
                <p>4. Use as a base for meals paired with protein & veg.</p>
                <p>5. Soaking or pressure-cooking aids digestibility.</p>
                <p>6. Favor minimally processed varieties for maximum nutrients.</p>
                <p>7. Rotate grains for variety and tolerance.</p>
            </div>

            <!-- 20 -->
            <div class="feature-card">
                <h3>Avocado</h3>
                <img class="food-img" src="images/avocado.jpg" alt="Avocado">
                <p>1. Rich source of monounsaturated fats and fiber.</p>
                <p>2. Contains potassium, folate and vitamin E.</p>
                <p>3. Helps absorption of fat-soluble vitamins from foods.</p>
                <p>4. Calorie-dense—use moderate portions for energy needs.</p>
                <p>5. Great as spread, in salads, or blended into smoothies.</p>
                <p>6. Gentle on digestion and satisfying for appetite control.</p>
                <p>7. Pair with lean protein and whole grains for balanced meals.</p>
            </div>
        </div>

        <a href="dashboard/logout.php" class="logout-btn">Logout</a>
    </main>

<script>
/* Diet-specific motivational quotes */
const quotes = [
    "Nourish to flourish — small choices, steady change. 🌿",
    "Food is fuel and comfort — choose what strengthens you. 🥗",
    "A balanced plate builds energy and resilience. 🍽️",
    "Eat colorful, eat varied — every color brings a gift. 🌈",
    "Food can be medicine when chosen with care. 🍎",
    "Simple, nutrient-dense meals often give the biggest benefit. 🌱",
    "Hydrate, rest, and include gentle protein at each meal. 💧"
];

function showQuote(){
    const i = Math.floor(Math.random() * quotes.length);
    document.getElementById('dailyQuote').innerText = quotes[i];
}
showQuote();
</script>
</body>
</html>

