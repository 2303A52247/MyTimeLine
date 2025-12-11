<?php
include('../config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header("Location: ../index.php"); // redirect to home or dashboard
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Email not registered.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | MyTimeline</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #4c1d95, #1e1b4b);
        overflow: hidden;
    }

    .bg {
        position: absolute;
        width: 200%;
        height: 200%;
        background: conic-gradient(from 90deg, #6366f1, #22d3ee, #4f46e5, #6366f1);
        animation: spin 15s linear infinite;
        filter: blur(250px);
        opacity: 0.25;
        z-index: 0;
    }
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

    .login-box {
        position: relative;
        z-index: 10;
        width: 400px;
        padding: 40px;
        border-radius: 20px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(15px);
        box-shadow: 0 0 25px rgba(99,102,241,0.4);
        text-align: center;
    }

    .login-box h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 15px;
        background: linear-gradient(90deg, #818cf8, #22d3ee);
        -webkit-background-clip: text;
        color: transparent;
    }

    .login-box p.subtitle {
        color: #c4b5fd;
        margin-bottom: 25px;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.3);
        background: rgba(255,255,255,0.15);
        color: #ffffff;
        font-size: 1rem;
        outline: none;
        transition: all 0.3s ease;
    }

    input::placeholder { color: #cbd5e1; }
    input:focus {
        background: rgba(255,255,255,0.25);
        box-shadow: 0 0 12px #a78bfa;
        color: #ffffff;
    }

    button {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(90deg, #6366f1, #22d3ee);
        color: white;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 0 20px rgba(99,102,241,0.5);
    }

    button:hover {
        transform: scale(1.05);
        box-shadow: 0 0 40px rgba(99,102,241,0.8);
    }

    .error { color: #f87171; margin-bottom: 10px; }
    .footer { margin-top: 15px; color: #c4b5fd; }
    .footer a { color: #facc15; text-decoration: none; }
    .footer a:hover { text-decoration: underline; }
</style>
</head>
<body>
    <div class="bg"></div>
    <div class="login-box">
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to continue your story ✨</p>

        <?php if(!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p class="footer">Don’t have an account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>