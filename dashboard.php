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

$enrolled_sql = "SELECT c.*, e.enrolled_at
                 FROM enrollments e 
                 JOIN courses c ON e.course_id = c.id 
                 WHERE e.user_id = ? 
                 ORDER BY e.enrolled_at DESC";
$enrolled_stmt = $conn->prepare($enrolled_sql);
$enrolled_stmt->bind_param("i", $id);
$enrolled_stmt->execute();
$enrolled_result = $enrolled_stmt->get_result();
$enrolled_courses = $enrolled_result->fetch_all(MYSQLI_ASSOC);

// إحصائيات
$total_courses = count($enrolled_courses);
$total_hours = intval($user['hours'] ?? 0);
$total_certs = intval($user['certificates'] ?? 0);
$completed_courses = intval($user['completed_courses'] ?? 0);

// تاريخ الانضمام
$joined = isset($user['created_at']) ? date("Y/m/d", strtotime($user['created_at'])) : '—';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> my info</title></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../sessions/session.css">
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
            --glow-shadow: 0 0 30px rgba(0, 242, 255, 0.2);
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
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1200px;
            height: 70px;
            background: rgba(13, 20, 38, 0.8);
            backdrop-filter: blur(var(--surface-blur));
            -webkit-backdrop-filter: blur(var(--surface-blur));
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            z-index: 1000;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
            color: var(--accent-primary);
            letter-spacing: 0.5px;
        }

        .nav-center {
            display: flex;
            gap: 30px;
        }

        .nav-center a {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            padding: 5px 0;
        }

        .nav-center a:hover, .nav-center a.active {
            color: var(--accent-primary);
        }

        .nav-center a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--accent-primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .nav-center a:hover::after, .nav-center a.active::after {
            width: 100%;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            border: 1px solid var(--glass-border);
        }

        .user-icon {
            color: var(--accent-secondary);
            font-size: 18px;
        }

        .username {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        .nav-icon-btn {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .nav-icon-btn:hover {
            color: var(--accent-primary);
            border-color: var(--accent-primary);
            background: rgba(0, 242, 255, 0.1);
        }

        /* Main Container */
        .container {
            padding-top: 140px;
            width: 90%;
            max-width: 1300px;
            margin: 0 auto;
            padding-bottom: 60px;
        }

        /* Welcome Section */
        .welcome-section {
            background: var(--bg-card);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--glass-border);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .welcome-text h1 {
            font-size: 32px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-text p {
            color: var(--text-muted);
            font-size: 16px;
        }

        .welcome-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            color: #000;
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 242, 255, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--glass-border);
            color: var(--text-main);
        }

        .btn-outline:hover {
            border-color: var(--accent-primary);
            color: var(--accent-primary);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--bg-card);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid var(--glass-border);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-primary);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .stat-icon.courses {
            background: rgba(0, 242, 255, 0.15);
            color: var(--accent-primary);
        }

        .stat-icon.hours {
            background: rgba(139, 92, 246, 0.15);
            color: var(--accent-secondary);
        }

        .stat-icon.certs {
            background: rgba(244, 114, 182, 0.15);
            color: var(--accent-tertiary);
        }

        .stat-icon.completed {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Section Title */
        .section-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--accent-primary);
        }

        /* Courses Grid */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 40px;
        }

        .course-card {
            background: var(--bg-card);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent-tertiary);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .course-image {
            height: 150px;
            background: linear-gradient(135deg, var(--accent-secondary), var(--accent-primary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #000;
        }

        .course-content {
            padding: 20px;
        }

        .course-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .course-price {
            color: var(--accent-primary);
            font-weight: 700;
            font-size: 18px;
        }

        .course-date {
            color: var(--text-muted);
            font-size: 12px;
        }

        .progress-container {
            margin-bottom: 15px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .progress-bar {
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .course-actions {
            display: flex;
            gap: 10px;
        }

        .course-actions .btn {
            flex: 1;
            justify-content: center;
            padding: 10px;
            font-size: 13px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
        }

        .empty-state i {
            font-size: 64px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .empty-state p {
            color: var(--text-muted);
            margin-bottom: 25px;
        }


        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .courses-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0 20px;
            }
            .nav-center {
                display: none;
            }
            .container {
                padding-top: 120px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .courses-grid {
                grid-template-columns: 1fr;
            }
            .welcome-section {
                flex-direction: column;
                text-align: center;
            }
            .welcome-actions {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include "navbar.php"; ?>

    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-text">
                <h1>مرحباً <?php echo htmlspecialchars($user['name']); ?> 👋</h1>
                <p>إليك ملخص نشاطك على منصة أكاديميتي التعليمية</p>
            </div>
            <div class="welcome-actions">
                <a href="../sessions/session.php" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    استكشف دورات جديدة
                </a>
                <a href="profile.php" class="btn btn-outline">
                    <i class="fa-solid fa-user"></i>
                    ملفي الشخصي
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon courses">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="stat-value"><?php echo $total_courses; ?></div>
                <div class="stat-label">الكورسات المسجلة</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon hours">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-value"><?php echo $total_hours; ?></div>
                <div class="stat-label">ساعات التعلم</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon certs">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div class="stat-value"><?php echo $total_certs; ?></div>
                <div class="stat-label">الشهادات</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon completed">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="stat-value"><?php echo $completed_courses; ?></div>
                <div class="stat-label">الكورسات المكتملة</div>
            </div>
        </div>

        <!-- Enrolled Courses -->
        <h2 class="section-title">
            <i class="fa-solid fa-graduation-cap"></i>
            كورساتي المسجلة
        </h2>

        <?php if (count($enrolled_courses) > 0): ?>
            <div class="courses-grid">
                <?php foreach ($enrolled_courses as $course): ?>
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <div class="course-content">
                            <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <div class="course-meta">
                                <span class="course-price">$<?php echo number_format($course['price'], 2); ?></span>
                                <span class="course-date">
                                    <i class="fa-regular fa-calendar ms-1"></i>
                                    <?php echo date("Y/m/d", strtotime($course['enrolled_at'])); ?>
                                </span>
                            </div>
                            <div class="progress-container">
                                <div class="progress-label">
                                    <span>التقدم</span>
                                    <span><?php echo intval($course['progress'] ?? 0); ?>%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo intval($course['progress'] ?? 0); ?>%"></div>
                                </div>
                            </div>
                            <div class="course-actions">
                                <a href="../course/course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary">
                                    <i class="fa-solid fa-play"></i>
                                    متابعة
                                </a>
                                <a href="../course/register_course.php?id=<?php echo $course['id']; ?>" class="btn btn-outline">
                                    <i class="fa-solid fa-info-circle"></i>
                                    التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa-solid fa-book-open-reader"></i>
                <h3>لم تسجل في أي دورة بعد</h3>
                <p>ابدأ رحلتك التعليمية الآن واستكشف مئات الدورات المتخصصة</p>
                <a href="../sessions/session.php" class="btn btn-primary">
                    <i class="fa-solid fa-search"></i>
                    تصفح الدورات
                </a>
            </div>
        <?php endif; ?>
    </div>


</body>
</html>