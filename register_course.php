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

// Check if ID exists
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../sessions/session.php");
    exit();
}

$id = intval($_GET['id']);

// Get course data from database
$stmt = mysqli_prepare($conn,
    "SELECT courses.*, instructors.name AS instructor_name 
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

// If form is submitted
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName']);
    $phone    = trim($_POST['phone']);

    if (empty($fullName) || empty($phone)) {
        $error = 'Please fill in all fields';
    } else {
        // Use user ID from session
        $user_id = $_SESSION['id'];

        $check = mysqli_prepare($conn, "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
        mysqli_stmt_bind_param($check, "ii", $user_id, $id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = 'You are already enrolled in this course!';
        } else {
            $insert = mysqli_prepare($conn, "INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
            mysqli_stmt_bind_param($insert, "ii", $user_id, $id);
            if (mysqli_stmt_execute($insert)) {
                $success = true;
            } else {
                $error = 'An error occurred during registration, please try again';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Enroll in <?= htmlspecialchars($course['title']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../course/register_course.css">
</head>

<body>

    <?php include "../users/navbar.php"; ?>

    <div class="container">

        <!-- Course Details - Data from Database -->
        <div class="course-details-card">
            <h2>Course Details</h2>

            <div class="detail-item">
                <span class="label">Course Name:</span>
                <span class="value"><?= htmlspecialchars($course['title']) ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Instructor:</span>
                <span class="value"><?= htmlspecialchars($course['instructor_name']) ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Status:</span>
                <span class="value"><?= $course['status'] == 'active' ? 'Available' : 'Not Available' ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Price:</span>
                <span class="value price-tag">$<?= number_format($course['price'], 2) ?></span>
            </div>

            <div class="divider"></div>

            <div class="total-price">
                <span>Total:</span>
                <span class="price-value">$<?= number_format($course['price'], 2) ?></span>
            </div>
        </div>

        <!-- Registration Form -->
        <div class="register-card">
            <h2>Course Enrollment</h2>
            <p class="subtitle">Fill in the following data to complete registration</p>

            <!-- Success message -->
            <?php if ($success): ?>
                <div style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin-bottom:15px; text-align:center;">
                    <i class="fa-solid fa-circle-check"></i>
                    Successfully enrolled in the course! 🎉
                </div>
            <?php endif; ?>

            <!-- Error message -->
            <?php if ($error): ?>
                <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:8px; margin-bottom:15px; text-align:center;">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form class="register-form" method="POST" action="register_course.php?id=<?= $course['id'] ?>">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
                    <i class="fa-solid fa-user input-icon"></i>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                    <i class="fa-solid fa-phone input-icon"></i>
                </div>

                <button type="submit" class="btn-submit">Confirm Enrollment</button>
            </form>

            <!-- Back buttons -->
            <div class="back-buttons">
                <a href="../course/course.php?id=<?= $course['id'] ?>" class="back-link">
                    <i class="fa-solid fa-arrow-right"></i>
                    Back to Course
                </a>
                <a href="../sessions/session.php" class="back-link courses-link">
                    <i class="fa-solid fa-graduation-cap"></i>
                    All Courses
                </a>
            </div>
        </div>
    </div>

    

</body>
</html>

