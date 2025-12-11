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

// Fetch the image to delete from uploads
$stmt = $conn->prepare("SELECT image FROM timeline_events WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if ($event) {
  // Delete image file if exists
  if (!empty($event['image'])) {
    $file_path = "../uploads/" . $event['image'];
    if (file_exists($file_path)) {
      unlink($file_path);
    }
  }

  // Delete DB record
  $delete = $conn->prepare("DELETE FROM timeline_events WHERE id=? AND user_id=?");
  $delete->bind_param("ii", $id, $user_id);
  $delete->execute();

  $message = "Event deleted successfully!";
} else {
  $message = "Event not found or you don’t have permission to delete it.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Event | MyTimeline</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: radial-gradient(circle at 30% 30%, #0b0c20, #05040b);
  color: #fff;
  font-family: 'Poppins', sans-serif;
  text-align: center;
}

.box {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 18px;
  padding: 40px;
  width: 400px;
  box-shadow: 0 0 25px rgba(124,58,237,0.3);
  animation: fadeIn 1s ease;
  backdrop-filter: blur(15px);
}

@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}

h2 {
  background: linear-gradient(90deg,#7c3aed,#22d3ee);
  -webkit-background-clip: text;
  color: transparent;
  font-weight: 700;
  font-size: 1.6rem;
  margin-bottom: 15px;
}

p { color: #bfcfff; font-size: 1rem; margin-bottom: 25px; }

a {
  text-decoration: none;
  color: white;
  background: linear-gradient(90deg,#7c3aed,#22d3ee);
  padding: 12px 25px;
  border-radius: 10px;
  font-weight: 600;
  box-shadow: 0 0 20px rgba(99,102,241,0.5);
  transition: 0.3s;
}
a:hover { transform: scale(1.05); box-shadow: 0 0 35px rgba(99,102,241,0.8); }

</style>
</head>
<body>
<div class="box">
  <h2>MyTimeline</h2>
  <p><?= htmlspecialchars($message) ?></p>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

<script>
// Auto redirect after 2 seconds
setTimeout(() => window.location.href = "dashboard.php", 2000);
</script>
</body>
</html>