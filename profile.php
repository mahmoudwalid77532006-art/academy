<?php
session_start();
include "connect.php";

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION["id"];

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$total_hours   = intval($user['hours']        ?? 0);
$total_courses = intval($user['courses']      ?? 0);
$total_certs   = intval($user['certificates'] ?? 0);
$joined        = isset($user['created_at']) ? date("Y/m/d", strtotime($user['created_at'])) : '—';
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../sessions/session.css">
    <title>My Profile - My Academy</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', 'Cairo', sans-serif;
        }

        :root {
            --bg-deep: #020617;
            --bg-card: rgba(15, 23, 42, 0.8);
            --accent-primary: #00f2ff;
            --accent-secondary: #8b5cf6;
            --accent-tertiary: #f472b6;
            --text-main: #ffffff;
            --text-muted: #a0aec0;
            --glass-border: rgba(255, 255, 255, 0.12);
            --surface-blur: 25px;
        }

        body {
            background-color: var(--bg-deep);
            color: var(--text-main);
            background-image:
                radial-gradient(circle at 10% 10%, rgba(139, 92, 246, 0.2) 0%, transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(0, 242, 255, 0.15) 0%, transparent 40%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background: rgba(13, 20, 38, 0.9);
            backdrop-filter: blur(var(--surface-blur));
            border-bottom: 1px solid var(--glass-border);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
            color: var(--accent-primary);
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--accent-primary);
        }

        .container {
            padding-top: 140px;
            width: 90%;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Profile Card */
        .profile-card {
            background: var(--bg-card);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid var(--glass-border);
            text-align: center;
        }

        .profile-header {
            margin-bottom: 30px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #000;
            margin: 0 auto 20px;
        }

        .profile-name {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .profile-email {
            color: var(--text-muted);
            font-size: 16px;
            margin-bottom: 10px;
        }

        .profile-joined {
            color: var(--accent-primary);
            font-size: 14px;
        }

        /* Stats */
        .stats-row {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--accent-primary);
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Buttons */
        .buttons-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            color: #000;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 242, 255, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #000;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 40px 0;
            color: var(--text-muted);
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0 20px;
            }
            .nav-links {
                display: none;
            }
            .stats-row {
                gap: 20px;
            }
            .buttons-group {
                flex-direction: column;
            }
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <!-- <?php include "navbar.php"; ?> -->

    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($user["name"]); ?></h1>
                <p class="profile-email">
                    <i class="fa-regular fa-envelope ms-2"></i>
                    <?php echo htmlspecialchars($user["email"]); ?>
                </p>
                <p class="profile-joined">
                    <i class="fa-regular fa-calendar ms-2"></i>
                    Join Date: <?php echo $joined; ?>
                </p>
            </div>

            <div class="stats-row">
                <div class="stat-item">
                    <div class="stat-value"><?php echo $total_courses; ?></div>
                    <div class="stat-label">Courses</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $total_hours; ?></div>
                    <div class="stat-label">Hours</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $total_certs; ?></div>
                    <div class="stat-label">Certificates</div>
                </div>
            </div>

            <div class="buttons-group">
                <a href="home.php" class="btn btn-primary">
                    <i class="fa-solid fa-house"></i>
                    Home
                </a>
                <a href="change_password.php" class="btn btn-warning">
                    <i class="fa-solid fa-key"></i>
                    Change Password
                </a>
                <a href="logout.php" class="btn btn-danger" onclick="return confirm('Do you want to logout?')">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>

    <!-- <footer class="footer">
        <p>© 2026 My Academy - All Rights Reserved</p>
    </footer> -->

</body>
</html>

