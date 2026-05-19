<?php
session_start();
include('../users/connect.php');

// Check login
if (!isset($_SESSION['id'])) {
    header("Location: ../users/index.php");
    exit();
}

// Get user data
$session_id = $_SESSION['id'];
$user_sql = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $session_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../sessions/session.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, 
    "SELECT courses.*, instructors.name AS instructor_name, instructors.bio AS instructor_bio 
     FROM courses 
     JOIN instructors ON courses.instructor_id = instructors.id 
     WHERE courses.id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$course = mysqli_fetch_assoc($result);

if (!$course) {
    header("Location: ../sessions/session.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($course['title']) ?> - Course Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../course/course.css">
</head>

<body>

    <?php include "../users/navbar.php"; ?>

    <div class="container">

        <!-- LEFT SIDE -->
        <div class="course-card">
            <div class="course-header">
                <img 
                    src="<?= !empty($course['thumbnail']) ? '../imgs/' . htmlspecialchars($course['thumbnail']) : '../imgs/default.jpeg' ?>"
                    alt="<?= htmlspecialchars($course['title']) ?>"
                    style="width:100%; height:180px; object-fit:cover; border-radius:10px 10px 0 0;">
            </div>
            <div class="course-body">
                <h3><?= htmlspecialchars($course['title']) ?></h3>
                <div class="rating">⭐ 4.5</div>
                <div class="price">$<?= number_format($course['price'], 2) ?></div>
                <div class="progress"><span></span></div>

                <div class="button-group">
                    <a href="../course/register_course.php?id=<?= $course['id'] ?>" class="btn">Enroll Now</a>
                    <a href="../sessions/session.php" class="btn-details">Courses</a>
                </div>
            </div>
        </div>

        <div class="right-section">

            <div class="video-box">
                <?php if (!empty($course['video_url'])): ?>
                    <iframe width="100%" height="315"
                            src="<?= htmlspecialchars($course['video_url']) ?>"
                            title="<?= htmlspecialchars($course['title']) ?>"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                    </iframe>
                <?php else: ?>
                    <div style="text-align:center; padding:40px; background:#f5f5f5; border-radius:10px;">
                        <i class="fa-solid fa-video" style="font-size:40px; color:#ccc;"></i>
                        <p>No video available at the moment</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="content-card">
                <h2><?= htmlspecialchars($course['title']) ?></h2>
                <p><?= htmlspecialchars($course['description']) ?></p>
            </div>

            <div class="content-card about">
                <h2>About This Course</h2>
                <p><?= htmlspecialchars($course['description']) ?></p>
                <div class="info">
                    <div>👨‍🏫 Instructor: <span><?= htmlspecialchars($course['instructor_name']) ?></span></div>
                    <div>📝 Bio: <span><?= htmlspecialchars($course['instructor_bio']) ?></span></div>
                    <div>💰 Price: <span>$<?= number_format($course['price'], 2) ?></span></div>
                    <div>✅ Status: <span><?= $course['status'] == 'active' ? 'Available' : 'Not Available' ?></span></div>
                </div>
            </div>

        </div>
    </div>


</body>
</html>

