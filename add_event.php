<?php
session_start();
include('../config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $description = trim($_POST['description']);
  $event_date = $_POST['event_date'];
  $user_id = $_SESSION['user_id'];
  $image_name = null;

  // Handle image upload
  if (!empty($_FILES['image']['name'])) {
    $target_dir = "../uploads/";
    $image_name = time() . "_" . basename($_FILES['image']['name']);
    $target_file = $target_dir . $image_name;
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
  }

  // Insert event
  $stmt = $conn->prepare("INSERT INTO timeline_events (user_id, title, description, event_date, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
  $stmt->bind_param("issss", $user_id, $title, $description, $event_date, $image_name);
  if ($stmt->execute()) {
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Error saving event. Please try again.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Event | MyTimeline</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --accent1: #7c3aed;
  --accent2: #22d3ee;
  --bg: #05040b;
  --muted: #bfcfff;
  --glass: rgba(255,255,255,0.05);
}
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }

body {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: radial-gradient(circle at 30% 30%, #0b0c20, #05040b);
  color: #fff;
  overflow: hidden;
}

.bg-glow {
  position: absolute;
  width: 150%;
  height: 150%;
  background: conic-gradient(from 90deg, var(--accent1), var(--accent2), #4f46e5, var(--accent1));
  animation: spin 18s linear infinite;
  filter: blur(250px);
  opacity: 0.25;
  z-index: 0;
}
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.container {
  position: relative;
  z-index: 10;
  width: 430px;
  background: rgba(255,255,255,0.04);
  border-radius: 20px;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 0 30px rgba(124,58,237,0.3);
  padding: 40px 35px;
  text-align: center;
  backdrop-filter: blur(15px);
  animation: fadeIn 1.2s ease;
}

@keyframes fadeIn {
  from { opacity:0; transform:translateY(30px); }
  to { opacity:1; transform:translateY(0); }
}

h1 {
  font-size: 1.8rem;
  font-weight: 700;
  background: linear-gradient(90deg,var(--accent1),var(--accent2));
  -webkit-background-clip:text;
  color: transparent;
  margin-bottom: 15px;
}

p.subtitle {
  font-size: 0.95rem;
  color: var(--muted);
  margin-bottom: 25px;
}

form {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

input[type="text"], textarea, input[type="date"] {
  padding: 10px 12px;
  border-radius: 10px;
  border: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.07);
  color: #fff;
  outline: none;
}
input::placeholder, textarea::placeholder { color: rgba(255,255,255,0.6); }

input[type="file"] {
  color: #cfcfff;
  font-size: 0.9rem;
  margin-top: 5px;
}

button {
  background: linear-gradient(90deg,var(--accent1),var(--accent2));
  border: none;
  border-radius: 12px;
  color: white;
  font-weight: 600;
  padding: 12px;
  margin-top: 10px;
  cursor: pointer;
  transition: 0.3s ease;
  box-shadow: 0 0 20px rgba(99,102,241,0.4);
}
button:hover {
  transform: scale(1.05);
  box-shadow: 0 0 40px rgba(99,102,241,0.7);
}

.back-link {
  display: inline-block;
  margin-top: 20px;
  color: #22d3ee;
  text-decoration: none;
  font-weight: 600;
}
.back-link:hover { text-decoration: underline; }

.preview {
  margin-top: 15px;
  border-radius: 12px;
  overflow: hidden;
  display: none;
}
.preview img {
  width: 100%;
  border-radius: 12px;
  object-fit: cover;
}
</style>
</head>
<body>
<div class="bg-glow"></div>
<div class="container">
  <h1>Add New Event</h1>
  <p class="subtitle">Capture your milestone — add a title, date, and photo that tells your story.</p>

  <?php if (isset($error)): ?>
    <p style="color:#f87171;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Event Title" required>
    <textarea name="description" placeholder="Description (optional)" rows="3"></textarea>
    <input type="date" name="event_date" required>
    <input type="file" name="image" accept="image/*" onchange="previewImg(event)">
    <div class="preview" id="previewBox"><img id="previewImg" src="" alt=""></div>
    <button type="submit">Save Event</button>
  </form>

  <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<script>
function previewImg(e) {
  const file = e.target.files[0];
  const box = document.getElementById('previewBox');
  const img = document.getElementById('previewImg');
  if (file) {
    img.src = URL.createObjectURL(file);
    box.style.display = 'block';
  } else {
    box.style.display = 'none';
  }
}
</script>
</body>
</html>