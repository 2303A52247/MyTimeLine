<?php
session_start();
include('../config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch user’s events
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM timeline_events WHERE user_id=? ORDER BY event_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$total = count($events);
$first = $last = "-";
if ($total) {
    $dates = array_column($events, 'event_date');
    sort($dates);
    $first = $dates[0];
    $last = end($dates);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MyTimeline | Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
  background:radial-gradient(circle at top left,#0a0115,#0b0320);
  color:#fff;
  min-height:100vh;
  padding:0 30px 80px;
  overflow-x:hidden;
}

/* 🔹 Navbar */
nav{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 0;
  position:sticky;
  top:0;
  background:rgba(20,20,40,0.6);
  backdrop-filter:blur(15px);
  z-index:100;
}
nav .logo{
  font-size:1.6rem;
  font-weight:700;
  background:linear-gradient(90deg,#7c3aed,#22d3ee);
  -webkit-background-clip:text;
  color:transparent;
}
nav ul{
  display:flex;
  gap:20px;
  list-style:none;
  align-items:center;
}
nav ul li a{
  color:#c7d2fe;
  text-decoration:none;
  font-weight:500;
  padding:8px 14px;
  border-radius:8px;
  transition:.3s;
}
nav ul li a:hover{
  background:linear-gradient(90deg,#7c3aed,#22d3ee);
  color:#fff;
}

/* 🌟 Profile dropdown */
.profile-menu {
  position: relative;
  display: inline-block;
}
#profileBtn {
  background: rgba(255,255,255,0.08);
  color: #c7d2fe;
  border: none;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
}
#profileBtn:hover {
  background: linear-gradient(90deg, #7c3aed, #22d3ee);
  color: #fff;
}
.dropdown {
  display: none;
  position: absolute;
  right: 0;
  top: 40px;
  background: rgba(20,20,40,0.95);
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(0,0,0,0.4);
  width: 180px;
  z-index: 999;
}
.dropdown a {
  display: block;
  padding: 10px 14px;
  text-decoration: none;
  color: #c7d2fe;
  font-size: 0.9rem;
}
.dropdown a:hover {
  background: linear-gradient(90deg, #7c3aed, #22d3ee);
  color: white;
}
.profile-menu.active .dropdown { display: block; }

/* 📖 Dashboard Main */
h1.page-title{
  font-size:1.8rem;
  background:linear-gradient(90deg,#818cf8,#22d3ee);
  -webkit-background-clip:text;
  color:transparent;
}
.lead{color:#c7d2fe;margin-bottom:20px;}
.timeline-wrap{margin-top:30px;}
.timeline-item{
  background:rgba(255,255,255,0.05);
  border-radius:14px;
  padding:18px 25px;
  margin-bottom:20px;
  box-shadow:0 0 20px rgba(99,102,241,0.3);
  transition:all .3s ease;
}
.timeline-item:hover{
  transform:translateY(-3px);
  box-shadow:0 0 35px rgba(124,58,237,0.6);
}
.timeline-item img{
  width:100%;
  max-width:400px;
  border-radius:10px;
  margin-top:12px;
}
.controls{
  display:flex;
  gap:15px;
  margin-top:20px;
  flex-wrap:wrap;
}
.btn{
  padding:10px 18px;
  border-radius:8px;
  text-decoration:none;
  color:#fff;
  background:linear-gradient(90deg,#7c3aed,#22d3ee);
  font-weight:600;
  transition:.3s;
}
.btn:hover{opacity:.85;transform:scale(1.03);}
</style>
</head>
<body>

<nav>
  <div class="logo">MyTimeline</div>
  <ul>
    <li><a href="../index.php">🏠 Home</a></li>
    <li><a href="diary_view.php">📖 View Diary</a></li>
    <li><a href="add_event.php">➕ Add Event</a></li>
    <li class="profile-menu">
      <button id="profileBtn">👤 <?= htmlspecialchars($_SESSION['user_name']) ?></button>
      <div class="dropdown">
        <a href="edit_profile.php"✏️ Edit Profile</a>
        <a href="logout.php" onclick="return confirm('Do you really want to logout?')">🚪 Logout</a>
      </div>
    </li>
  </ul>
</nav>

<main>
  <h1 class="page-title">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
  <p class="lead">Your personal timeline — relive your story, one memory at a time ✨</p>

  <div class="controls">
    <a href="add_event.php" class="btn">+ Add Event</a>
    <a href="diary_view.php" class="btn">📘 Generate Diary</a>
  </div>

  <div class="timeline-wrap">
    <?php if (!$events): ?>
      <p>No events added yet. Start by adding your first memory!</p>
    <?php else: ?>
      <?php foreach ($events as $e): ?>
        <div class="timeline-item">
          <h3><?= htmlspecialchars($e['title']) ?></h3>
          <p><small><?= htmlspecialchars($e['event_date']) ?></small></p>
          <p><?= nl2br(htmlspecialchars($e['description'])) ?></p>
          <?php if (!empty($e['image'])): ?>
            <img src="../uploads/<?= htmlspecialchars($e['image']) ?>" alt="Event Image">
          <?php endif; ?>
          <div style="margin-top:10px;">
            <a href="edit_event.php?id=<?= $e['id'] ?>" class="btn" style="padding:6px 12px;font-size:.85rem;">Edit</a>
            <a href="delete_event.php?id=<?= $e['id'] ?>" class="btn" style="padding:6px 12px;font-size:.85rem;background:#ef4444;" onclick="return confirm('Delete this event?')">Delete</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</main>

<script>
// Profile dropdown
document.getElementById("profileBtn").addEventListener("click", () => {
  document.querySelector(".profile-menu").classList.toggle("active");
});
window.addEventListener("click", (e) => {
  if (!e.target.closest(".profile-menu")) {
    document.querySelector(".profile-menu").classList.remove("active");
  }
});
</script>

</body>
</html>