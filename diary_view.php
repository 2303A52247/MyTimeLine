<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$user_name = htmlspecialchars($_SESSION['user_name'] ?? 'User');

// Fetch user's events
$stmt = $conn->prepare("SELECT * FROM timeline_events WHERE user_id=? ORDER BY event_date ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MyTimeline | My Life Diary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
:root {
  --accent1: #7c3aed;
  --accent2: #22d3ee;
}
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
}
body {
  background: radial-gradient(circle at 10% 20%, #110929, #05040b);
  color: #fff;
  height: 100vh;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

/* 📖 Book styling */
.book {
  width: 850px;
  height: 520px;
  position: relative;
  perspective: 2400px;
  perspective-origin: 50% 50%;
  margin-top: 30px;
}
.page {
  width: 100%;
  height: 100%;
  background: linear-gradient(115deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
  border-radius: 0 10px 10px 0;
  border: 1px solid rgba(255,255,255,0.15);
  backdrop-filter: blur(20px);
  box-shadow: inset -10px 0 25px rgba(0,0,0,0.3), 0 0 40px rgba(124,58,237,0.3);
  position: absolute;
  top: 0; left: 0;
  transform-origin: left center;
  transform-style: preserve-3d;
  transition: transform 1.3s cubic-bezier(.85,.02,.15,1), box-shadow 0.5s ease;
  overflow: hidden;
  padding: 40px;
}
.page::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.0) 100%);
  opacity: 0;
  transition: opacity 0.8s ease;
}
.page.flipped {
  transform: rotateY(-180deg) skewY(-3deg) scaleX(0.98);
  box-shadow: inset 10px 0 25px rgba(0,0,0,0.3);
}
.page.turning {
  transform: rotateY(-90deg) skewY(-5deg) scaleX(0.96);
  box-shadow: inset 0px 0 40px rgba(124,58,237,0.6);
}
.page.turning::before { opacity: 0.4; }
.page:hover { cursor: pointer; }

/* Titles & Descriptions */
h2 {
  color: #fff;
  margin-bottom: 6px;
  font-size: 1.4rem;
}
.date {
  color: #a5b4fc;
  font-size: .9rem;
  margin-bottom: 12px;
}
.desc {
  color: #e2e8f0;
  line-height: 1.5;
  font-size: 0.95rem;
}

/* 🖼️ Image beside description */
.event-layout {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 25px;
  margin-top: 15px;
  flex-wrap: wrap;
}
.event-image {
  flex: 1 1 45%;
  display: flex;
  justify-content: center;
  align-items: center;
}
.event-image img {
  width: 100%;
  max-width: 350px;
  border-radius: 18px;
  box-shadow: 0 15px 35px rgba(99,102,241,0.5);
  transition: all 0.3s ease;
  transform: rotate(-2deg);
}
.event-image img:hover {
  transform: rotate(0deg) scale(1.03);
  box-shadow: 0 25px 50px rgba(124,58,237,0.7);
}
.event-desc {
  flex: 1 1 50%;
  text-align: left;
}
.event-desc .desc {
  font-size: 1.05rem;
  line-height: 1.7;
  color: #e2e8f0;
  text-shadow: 0 0 10px rgba(255,255,255,0.1);
}

/* Responsive diary pages */
@media (max-width: 768px) {
  .event-layout { flex-direction: column; text-align: center; }
  .event-desc { text-align: center; }
}

/* 📘 Cover Page */
.cover {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
}
.cover h1 {
  font-size: 2.5rem;
  background: linear-gradient(90deg, var(--accent1), var(--accent2));
  -webkit-background-clip: text;
  color: transparent;
  margin-bottom: 15px;
  animation: fadeUp 1.2s ease forwards;
}
.diary-subtitle {
  color: rgba(255,255,255,0.95);
  font-size: 1.05rem;
  letter-spacing: 0.3px;
  text-shadow: 0 2px 10px rgba(0,0,0,0.6);
  font-weight: 500;
  background: rgba(10,10,20,0.4);
  display: inline-block;
  padding: 8px 18px;
  border-radius: 12px;
  box-shadow: 0 0 25px rgba(124,58,237,0.3);
  backdrop-filter: blur(10px);
  opacity: 0;
  animation: fadeIn 2.5s ease forwards 0.8s;
}
.user-name {
  background: linear-gradient(90deg, #7c3aed, #22d3ee);
  -webkit-background-clip: text;
  color: transparent;
  font-weight: 600;
}

/* 🔮 Animations */
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(10px);}
  to {opacity: 1; transform: translateY(0);}
}
@keyframes fadeUp {
  from {opacity: 0; transform: translateY(30px);}
  to {opacity: 1; transform: translateY(0);}
}

/* Glow border */
.book::after {
  content: "";
  position: absolute;
  inset: -20px;
  border-radius: 10px;
  box-shadow: 0 0 60px rgba(124,58,237,0.6);
  z-index: -1;
}

/* Nav */
nav {
  position: fixed;
  top: 15px;
  right: 30px;
  display: flex;
  gap: 15px;
  z-index: 10;
}
nav a {
  color: #a5b4fc;
  text-decoration: none;
  background: rgba(255,255,255,0.05);
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 0.9rem;
  font-weight: 600;
  transition: all 0.3s;
}
nav a:hover {
  background: linear-gradient(90deg, var(--accent1), var(--accent2));
  color: white;
}
</style>
</head>
<body>

<nav>
  <a href="dashboard.php">🏠 Home</a>
  <a href="#" id="downloadBook">📥 Download Book</a>
</nav>

<div class="book" id="book">
  <div class="page cover">
    <h1>📘 My Life Diary</h1>
    <p class="diary-subtitle">
      <span class="user-name"><?= $user_name ?></span> — where memories breathe and moments live forever.
    </p>
  </div>

  <?php if (count($events) > 0): ?>
    <?php foreach ($events as $e): ?>
      <div class="page">
        <h2><?= htmlspecialchars($e['title']) ?></h2>
        <div class="date"><?= htmlspecialchars($e['event_date']) ?></div>
        <div class="event-layout">
          <?php if (!empty($e['image'])): ?>
            <div class="event-image">
              <img src="../uploads/<?= htmlspecialchars($e['image']) ?>" alt="Event Image">
            </div>
          <?php endif; ?>
          <div class="event-desc">
            <div class="desc"><?= nl2br(htmlspecialchars($e['description'])) ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
      <div class="page cover">
        <h2>No Memories Yet</h2>
        <p>Add your first event from your dashboard to start your story.</p>
      </div>
  <?php endif; ?>

  <div class="page cover">
    <h1>✨ The End</h1>
    <p>Your memories live here forever.</p>
  </div>
</div>

<script>
const pages = document.querySelectorAll('.page');
let current = 0;
pages.forEach((p,i)=>p.style.zIndex = pages.length - i);

function flipPage(next){
  if(next > current && current < pages.length - 1){
    pages[current].classList.add('turning');
    setTimeout(()=>{
      pages[current].classList.remove('turning');
      pages[current].classList.add('flipped');
      current++;
    }, 400);
  } else if(next < current && current > 0){
    current--;
    pages[current].classList.remove('flipped');
    pages[current].classList.add('turning');
    setTimeout(()=>{
      pages[current].classList.remove('turning');
    }, 400);
  }
}
document.querySelector('.book').addEventListener('click', e=>{
  const mid = window.innerWidth / 2;
  if(e.clientX > mid) flipPage(current + 1);
  else flipPage(current - 1);
});
</script>

</body>
</html>