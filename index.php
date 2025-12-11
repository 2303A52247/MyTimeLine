<?php
session_start();
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MyTimeline — Every Life Has a Story</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
:root {
  --accent1: #7c3aed;
  --accent2: #22d3ee;
  --accent3: #a78bfa;
  --bg: #05040b;
  --muted: #bfcfff;
  --glass: rgba(255,255,255,0.04);
}
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
body {
  background: linear-gradient(180deg, #05040b, #0b0c20);
  color: #eaf2ff;
  overflow-x: hidden;
}

/* Background Orbs */
.orb {
  position: fixed;
  border-radius: 50%;
  filter: blur(160px);
  opacity: 0.25;
  z-index: 0;
  pointer-events: none;
  animation: orbspin 40s linear infinite;
}
@keyframes orbspin { from { transform: rotate(0); } to { transform: rotate(360deg); } }
.o1 { width: 560px; height: 560px; left: -12%; top: -14%; background: radial-gradient(circle at 30% 30%, var(--accent1), #5b21b6 60%); }
.o2 { width: 420px; height: 420px; right: -8%; bottom: -18%; background: radial-gradient(circle at 70% 30%, var(--accent2), #06b6d4 50%); }
.o3 { width: 340px; height: 340px; left: 48%; top: 42%; background: radial-gradient(circle at 40% 60%, #a78bfa, var(--accent1) 60%); opacity: .22; }

/* Header */
header {
  position: fixed;
  width: 100%;
  top: 0;
  padding: 18px 34px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  backdrop-filter: blur(10px);
  z-index: 10;
}
.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  color: #fff;
  text-decoration: none;
}
.hex {
  width: 54px; height: 54px;
  background: linear-gradient(135deg, var(--accent1), var(--accent2));
  clip-path: polygon(25% 4%, 75% 4%, 100% 50%, 75% 96%, 25% 96%, 0% 50%);
  display: flex; align-items: center; justify-content: center;
  transition: transform .4s ease, box-shadow .4s ease;
  box-shadow: 0 10px 30px rgba(124,58,237,0.25);
  animation: hexpulse 5s ease-in-out infinite;
}
@keyframes hexpulse {
  0%,100%{box-shadow:0 0 25px rgba(124,58,237,0.4),0 0 60px rgba(34,211,238,0.2);}
  50%{box-shadow:0 0 40px rgba(124,58,237,0.6),0 0 80px rgba(34,211,238,0.3);}
}
.hex:hover { transform: rotate(-6deg) scale(1.05); }
.hex svg { width: 30px; height: 30px; fill: white; }
.brand .title { font-weight: 700; font-size: 1rem; color: #fff; }

nav { display: flex; gap: 18px; align-items: center; }
nav a { color: var(--muted); text-decoration: none; font-weight: 600; transition: 0.2s; }
nav a:hover { color: #fff; }
.cta {
  padding: 10px 14px;
  border-radius: 12px;
  background: linear-gradient(90deg, var(--accent1), var(--accent2));
  color: #fff;
  font-weight: 700;
  text-decoration: none;
}

/* Hero */
.hero {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: 140px auto 80px;
  padding: 0 40px;
  gap: 40px;
}
.hero-left h1 {
  font-size: 3rem;
  font-weight: 800;
  line-height: 1.1;
  background: linear-gradient(90deg, var(--accent2), var(--accent1));
  -webkit-background-clip: text;
  color: transparent;
}
.hero-left p {
  color: #dbe7ff;
  margin: 20px 0 30px;
  font-size: 1.1rem;
}
.btns { display: flex; gap: 16px; }
.btns a {
  text-decoration: none;
  padding: 14px 26px;
  border-radius: 12px;
  font-weight: 700;
  transition: .25s;
}
.primary { background: linear-gradient(90deg, var(--accent1), var(--accent2)); color: #fff; box-shadow: 0 15px 40px rgba(124,58,237,0.25); }
.secondary { border: 1px solid rgba(255,255,255,0.15); color: var(--muted); }
.primary:hover { transform: scale(1.05); }

/* Right-side icons */
.hero-right {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 35px;
  position: relative;
}
.tool {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: radial-gradient(circle at 30% 30%, rgba(124,58,237,0.3), rgba(34,211,238,0.1));
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 32px;
  cursor: pointer;
  box-shadow: 0 0 25px rgba(124,58,237,0.3);
  transition: all 0.3s ease;
  animation: slowpulse 6s ease-in-out infinite;
  position: relative;
}
@keyframes slowpulse {
  0%,100% { box-shadow: 0 0 25px rgba(124,58,237,0.25), 0 0 60px rgba(34,211,238,0.1); }
  50% { box-shadow: 0 0 40px rgba(124,58,237,0.5), 0 0 90px rgba(34,211,238,0.2); }
}
.tool:hover {
  transform: scale(1.15);
  box-shadow: 0 0 45px rgba(124,58,237,0.6), 0 0 90px rgba(34,211,238,0.3);
}
.desc-card {
  position: absolute;
  left: 90px;
  top: 50%;
  transform: translateY(-50%) translateX(20px);
  opacity: 0;
  pointer-events: none;
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.1);
  backdrop-filter: blur(12px);
  border-radius: 14px;
  padding: 16px 20px;
  min-width: 240px;
  color: #eaf2ff;
  font-size: 0.9rem;
  line-height: 1.4;
  transition: all 0.35s cubic-bezier(.2,.9,.2,1);
  box-shadow: 0 10px 40px rgba(0,0,0,0.4);
}
.tool:hover .desc-card {
  opacity: 1;
  transform: translateY(-50%) translateX(0);
}

/* Features */
.section {
  max-width: 1100px;
  margin: 60px auto;
  padding: 20px;
  text-align: center;
}
.section h2 { font-size: 1.8rem; color: var(--muted); margin-bottom: 10px; }
.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
  gap: 20px;
  margin-top: 20px;
}
.feature {
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 20px;
  color: var(--muted);
  backdrop-filter: blur(6px);
}
.feature h4 { color: var(--accent2); margin-bottom: 8px; }

/* Footer */
footer {
  text-align: center;
  color: var(--muted);
  padding: 30px 0;
  border-top: 1px solid rgba(255,255,255,0.05);
  font-size: 0.9rem;
}

@media (max-width: 900px) {
  .hero { flex-direction: column; text-align: center; }
  .hero-right { flex-direction: row; justify-content: center; gap: 20px; }
  .desc-card { display: none; }
}
</style>
</head>
<body>

<div class="orb o1"></div>
<div class="orb o2"></div>
<div class="orb o3"></div>

<header>
  <a href="#home" class="brand">
    <div class="hex">
      <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
        <path d="M17 34 L17 14 L24 26 L31 14 L31 34" fill="white"/>
        <rect x="33" y="12" width="7" height="20" rx="1.5" fill="white"/>
      </svg>
    </div>
    <div class="title">MyTimeline</div>
  </a>
  <nav>
    <a href="#home">Home</a>
    <a href="#features">Features</a>
    <a href="#how">How it Works</a>
    <a href="pages/dashboard.php" class="cta">Open Dashboard</a>
  </nav>
</header>

<section class="hero" id="home">
  <div class="hero-left">
    <h1>Every life is a story — let yours unfold beautifully</h1>
    <p>MyTimeline transforms your memories into a living, illustrated diary. Add photos, write reflections, and generate a downloadable keepsake that feels handcrafted.</p>
    <div class="btns">
      <a href="pages/register.php" class="primary">Get Started — Free</a>
      <a href="pages/login.php" class="secondary">Sign in</a>
    </div>
  </div>

  <div class="hero-right">
    <div class="tool">📷<div class="desc-card">Capture moments with photos — preserve the emotion behind each memory.</div></div>
    <div class="tool">🗓<div class="desc-card">Visualize your journey — every event, every milestone in a clean timeline.</div></div>
    <div class="tool">📘<div class="desc-card">Generate a handcrafted diary PDF — beautiful, personal, timeless.</div></div>
  </div>
</section>

<section id="features" class="section">
  <h2>Features</h2>
  <div class="features-grid">
    <div class="feature"><h4>📸 Capture Memories</h4><p>Add photos and notes to preserve the essence of every milestone.</p></div>
    <div class="feature"><h4>🧭 Visualize Growth</h4><p>Scroll through an interactive, cinematic timeline of your life.</p></div>
    <div class="feature"><h4>📖 Export Diary</h4><p>Generate a downloadable, illustrated diary for safekeeping.</p></div>
  </div>
</section>

<section id="how" class="section">
  <h2>How It Works</h2>
  <div class="features-grid">
    <div class="feature"><h4>1. Add Events</h4><p>Title, date, images, and reflections — simple and intuitive.</p></div>
    <div class="feature"><h4>2. Visualize</h4><p>Filter by year or theme to see your journey unfold beautifully.</p></div>
    <div class="feature"><h4>3. Generate</h4><p>Create a custom PDF diary that feels like a personal treasure.</p></div>
  </div>
</section>

<footer>© <?= date('Y') ?> MyTimeline — Built by <?= htmlspecialchars($_SESSION['user_name'] ?? 'You') ?></footer>

</body>
</html>