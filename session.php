<?php
session_start();
include('../users/connect.php');

// Check login
if (!isset($_SESSION['id'])) {
    header("Location: ../users/index.php");
    exit();
}

// Get user data
$id = $_SESSION['id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

// Get courses from database
$courses_result = mysqli_query($conn, "SELECT courses.*, instructors.name AS instructor_name 
                                FROM courses 
                                JOIN instructors ON courses.instructor_id = instructors.id
                                WHERE courses.status = 'active'");
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Outfit:wght@100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="session.css">
    <title>My Academy - Courses</title>
</head>

<body>

    <!-- Navbar -->
    <?php include "../users/navbar.php"; ?>

    <section class="hero">
        <h1>Explore Educational Courses</h1>
        <p>Choose from hundreds of specialized courses and start your journey</p>

        <input type="text" placeholder="Search for a course...">
        <div class="filters">
            <div class="filters1">
                <h3>Category</h3>
                <select>
                    <option>Programming</option>
                    <option>Design</option>
                    <option>Marketing</option>
                </select>
            </div>

            <div class="filters2">
                <h3>Level</h3>
                <select>
                    <option>Beginner</option>
                    <option>Intermediate</option>
                    <option>Advanced</option>
                </select>
            </div>
        </div>
    </section>

    <section class="courses">

        <?php if (mysqli_num_rows($courses_result) > 0): ?>
            <?php while ($course = mysqli_fetch_assoc($courses_result)): ?>
                <div class="card">
                    <div class="card-top">
                        <img style="height: 200px; width: 100%;" 
                             src="<?= !empty($course['thumbnail']) ? '../imgs/' . htmlspecialchars($course['thumbnail']) : '../imgs/default.jpeg' ?>" 
                             alt="<?= htmlspecialchars($course['title']) ?>">
                    </div>
                    <h3><?= htmlspecialchars($course['title']) ?></h3>
                    <p><?= htmlspecialchars($course['description']) ?></p>
                    <div class="card-footer">
                        <span class="price">$<?= number_format($course['price'], 2) ?></span>
                        <a href="../course/course.php?id=<?= $course['id'] ?>" class="btn-details">Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; font-size:18px;">No courses available at the moment</p>
        <?php endif; ?>

    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">

            <div class="footer-col">
                <h3 class="footer-logo">My Academy</h3>
                <p>An educational platform specialized in providing high-quality courses for the job market.</p>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="../users/home.php">Home</a></li>
                    <li><a href="../sessions/session.php">Courses</a></li>
                    <li><a href="#about-section">About Us</a></li>
                    <li><a href="#contact-section">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul class="contact">
                    <li>amrramad2252@gmail.com</li>
                    <li>+201026306361</li>
                    <li>Zagazig, Sharkia Governorate, Egypt</li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            © 2026 All Rights Reserved by My Academy
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</body>
</html>

