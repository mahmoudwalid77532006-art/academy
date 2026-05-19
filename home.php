<?php
session_start();
include "../users/connect.php";

// Check login (optional for public page)
if (isset($_SESSION["id"])) {
    $id = $_SESSION["id"];
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
} else {
    // Guest user - default data
    $user = [
        'username' => 'User',
        'email' => '',
        'courses' => 0,
        'hours' => 0,
        'certificates' => 0,
        'created_at' => null
    ];
}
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
  <link rel="stylesheet" href="../home/main.css">
  <title>My Academy - Home</title>
</head>

<body>
  
  <?php include "../users/navbar.php"; ?>

  <section class="stats">
    <div class="stat-box">
      <h2>6+</h2>
      <p>Available Courses</p>
    </div>

    <div class="stat-box">
      <h2>50K+</h2>
      <p>Active Students</p>
    </div>

    <div class="stat-box">
      <h2>4.8</h2>
      <p>Average Rating</p>
    </div>
  </section>
  <hr>

  <section class="choose-us-section">

    <div class="container my-5">
      <div class="row g-3">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card-acadmy">
            <i class="fas fa-book fa-2x"></i>
            <h3>High-Quality Content</h3>
            <p>Carefully designed courses by expert professionals</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card-acadmy">
            <i class="fas fa-award fa-2x"></i>
            <h3>Recognized Certificates</h3>
            <p>Get certificates upon course completion</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card-acadmy">
            <i class="fas fa-user fa-2x"></i>
            <h3>Supportive Community</h3>
            <p>Learn with thousands of students and professionals</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card-acadmy">
            <i class="fas fa-arrow-up-right-from-square fa-2x"></i>
            <h3>Continuous Development</h3>
            <p>Regularly updated content with latest trends</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials">
    <h2 class="gradient-text">What Our Students Say</h2>

    <div class="cards">
      <div class="card">
        <h3>Mohamed Ali</h3>
        <p>The course helped me develop my skills significantly.</p>
        <div class="stars">★★★★★</div>
      </div>

      <div class="card">
        <h3>Fatima Mahmoud</h3>
        <p>Easy and well-organized explanation, I recommend for beginners.</p>
        <div class="stars">★★★★★</div>
      </div>

      <div class="card">
        <h3>Ahmed Hassan</h3>
        <p>Best educational platform I've used, content is very clear.</p>
        <div class="stars">★★★★★</div>
      </div>
    </div>
  </section>

  <!-- About Us Section -->
  <section id="about-section" class="about-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="about-content">
            <h2 class="gradient-text">About My Academy</h2>
            <p>My Academy is a leading educational platform that started with brilliance and support for millions of students worldwide.</p>
            <p>We are committed to providing high-quality courses from expert professionals with years of practical experience.</p>
            <p>Advanced technology and a professional support team ensure you an unforgettable learning experience and continuous skill development.</p>
            <div class="about-stats">
              <div class="stat">
                <h3>+10,000</h3>
                <p>Students Enrolled</p>
              </div>
              <div class="stat">
                <h3>100%</h3>
                <p>Student Satisfaction</p>
              </div>
              <div class="stat">
                <h3>50+</h3>
                <p>Expert Instructors</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="about-image">
            <div class="about-image-box">
              <i class="fas fa-graduation-cap fa-5x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact-section" class="contact-section">
    <div class="container">
      <div class="contact-header">
        <h2 class="gradient-text">Contact Us</h2>
        <p>We have a dedicated team to answer all your inquiries</p>
      </div>
      <div class="row g-4 mt-5">
        <div class="col-lg-6">
          <form class="contact-form">
            <div class="form-group">
              <input type="text" placeholder="Full Name" class="form-control" required>
            </div>
            <div class="form-group">
              <input type="email" placeholder="Email Address" class="form-control" required>
            </div>
            <div class="form-group">
              <input type="tel" placeholder="Phone Number" class="form-control" required>
            </div>
            <div class="form-group">
              <textarea placeholder="Your Message" rows="5" class="form-control" required></textarea>
            </div>
            <button type="submit" class="submit-btn">Send Message</button>
          </form>
        </div>
        <div class="col-lg-6">
          <div class="contact-info">
            <div class="info-item">
              <i class="fas fa-map-marker-alt"></i>
              <div>
                <h4>Address</h4>
                <p>Zagazig, Sharkia Governorate, Egypt</p>
              </div>
            </div>
            <div class="info-item">
              <i class="fas fa-phone"></i>
              <div>
                <h4>Phone Number</h4>
                <p dir="ltr">+201026306361</p>
              </div>
            </div>
            <div class="info-item">
              <i class="fas fa-envelope"></i>
              <div>
                <h4>Email</h4>
                <p>amrramad2252@gmail.com</p>
              </div>
            </div>
            <div class="info-item">
              <i class="fas fa-clock"></i>
              <div>
                <h4>Working Hours</h4>
                <p>Saturday - Thursday: 9 AM to 6 PM</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
          <li><a href="home.php">Home</a></li>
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
  <script>
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          const staggerItems = entry.target.querySelectorAll('.card-acadmy, .card');
          staggerItems.forEach((item, index) => {
            item.style.transitionDelay = `${index * 0.1}s`;
            item.classList.add('revealed');
          });
        }
      });
    }, observerOptions);

    document.querySelectorAll('section, .card-container, .academy-cards-container').forEach(el => {
      el.classList.add('reveal-on-scroll');
      observer.observe(el);
    });
  </script>
  <script src="validation.js"></script>
</body>

</html>

