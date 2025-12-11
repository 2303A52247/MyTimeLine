<?php
session_start();
include('../config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;

if (!$id) {
  header("Location: dashboard.php");
  exit;
}

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM timeline_events WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
  header("Location: dashboard.php");
  exit;
}

// Update event on form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $description = trim($_POST['description']);
  $event_date = $_POST['event_date'];
  $image_name = $event['image']; // default old image

  // Image upload (optional)
  if (!empty($_FILES['image']['name'])) {
    $target_dir = "../uploads/";
    $image_name = time() . "_" . basename($_FILES['image']['name']);
    $target_file = $target_dir . $image_name;
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
  }

  $update = $conn->prepare("UPDATE timeline_events SET title=?, description=?, event_date=?, image=? WHERE id=? AND user_id=?");
  $update->bind_param("ssssii", $title, $description, $event_date, $image_name, $id, $user_id);
  if ($update->execute()) {
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Error updating event. Please try again.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Event | MyTimeline</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --accent1: #7c3aed;
  --accent2: #22d3ee;
  --muted: #bfcfff;
}
* { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins',sans-serif; }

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
  width: 450px;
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

.preview {
  margin-top: 15px;
  border-radius: 12px;
  overflow: hidden;
}
.preview img {
  width: 100%;
  border-radius: 12px;
  object-fit: cover;
}

.back-link {
  display: inline-block;
  margin-top: 15px;
  color: #22d3ee;
  text-decoration: none;
  font-weight: 600;
}
.back-link:hover { text-decoration: underline; }

.error { color: #f87171; margin-bottom: 10px; }
</style>
</head>
<body>
<div class="bg-glow"></div>
<div class="container">
  <h1>Edit Event</h1>
  <p class="subtitle">Update your memory — refine, change, or relive the moment beautifully ✨</p>

  <?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>
    <textarea name="description" rows="3"><?= htmlspecialchars($event['description']) ?></textarea>
    <input type="date" name="event_date" value="<?= htmlspecialchars($event['event_date']) ?>" required>

    <label style="color:var(--muted); font-size:0.9rem;">Current Image:</label>
    <div class="preview"><img id="previewImg" src="/mytimeline/uploads/<?= htmlspecialchars($event['image']) ?>" alt="Event image"></div>

    <input type="file" name="image" accept="image/*" onchange="previewNewImg(event)">
    <button type="submit">Save Changes</button>
  </form>

  <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<script>
function previewNewImg(e) {
  const file = e.target.files[0];
  const img = document.getElementById('previewImg');
  if (file) {
    img.src = URL.createObjectURL(file);
  }
}
</script>
</body>
</html>