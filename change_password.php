<?php
session_start();
include "connect.php";

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['id'];
$stmt0 = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt0->bind_param("i", $id);
$stmt0->execute();
$user = $stmt0->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main.css">
  <link rel="stylesheet" href="../sessions/session.css">
  <title>Change Password - My Academy</title>
  <style>
    body {
      background-color: #020617;
      color: #ffffff;
      overflow-x: hidden;
      scroll-behavior: smooth;
      background-image: radial-gradient(circle at 0% 0%, rgba(139, 92, 246, 0.2) 0%, transparent 50%), 
                        radial-gradient(circle at 100% 100%, rgba(0, 242, 255, 0.15) 0%, transparent 50%);
      background-attachment: fixed;
    }
  
    .change-pw-page {
      min-height: 100vh;
      padding-top: 130px;
      padding-bottom: 60px;
    }
    
    .change-pw-card {
      background: rgba(4, 18, 51, 0.85);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 24px;
      padding: 40px;
      max-width: 460px;
      margin: 0 auto;
      box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    }
    
    .change-pw-card h2 {
      text-align: center;
      font-size: 22px;
      font-weight: 700;
      margin-bottom: 28px;
      background: linear-gradient(135deg, #00f2ff, #8b5cf6);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .change-pw-card label {
      font-size: 13px;
      color: #a0aec0;
      margin-bottom: 6px;
      display: block;
    }
    
    .change-pw-card input[type="password"] {
      width: 100%;
      padding: 11px 14px;
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 10px;
      color: #ffffff;
      font-size: 14px;
      margin-bottom: 16px;
      transition: border-color 0.3s;
    }
    
    .change-pw-card input[type="password"]:focus {
      outline: none;
      border-color: #00f2ff;
    }
    
    .pw-btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 12px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 4px;
    }
    
    .pw-btn-primary {
      background: linear-gradient(135deg, #00f2ff, #0ea5e9);
      color: #000;
    }
    
    .pw-btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 24px rgba(0,242,255,0.35);
    }
    
    .pw-back {
      display: block;
      text-align: center;
      margin-top: 16px;
      font-size: 13px;
      color: #a0aec0;
      text-decoration: none;
      transition: color 0.2s;
    }
    
    .pw-back:hover {
      color: #00f2ff;
    }
  </style>
</head>
<body>

  <?php if (isset($_SESSION['message'])): ?>
  <div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show m-3" role="alert">
    <?= $_SESSION['message'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php unset($_SESSION['message'], $_SESSION['msg_type']); endif; ?>

  <!-- Navbar -->
  <?php include "navbar.php"; ?>

  <div class="change-pw-page">
    <div class="container">
      <div class="change-pw-card">
        <h2><i class="fa-solid fa-key" style="margin-right:8px"></i>Change Password</h2>

        <form action="update.php" method="post">
          <label>Current Password</label>
          <input type="password" name="current_password" placeholder="••••••••" required>

          <label>New Password</label>
          <input type="password" name="new_password" placeholder="••••••••" required>

          <label>Confirm New Password</label>
          <input type="password" name="confirm_password" placeholder="••••••••" required>

          <button type="submit" class="pw-btn pw-btn-primary">
            <i class="fa-solid fa-check" style="margin-right:8px"></i>Change Password
          </button>
        </form>
        
        <a href="profile.php" class="pw-back">
          <i class="fa-solid fa-arrow-right" style="margin-right:6px"></i>Back to Profile
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

