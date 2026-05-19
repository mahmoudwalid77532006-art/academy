<?php
$nav_username  = htmlspecialchars($user['username']  ?? 'User');
$nav_email     = htmlspecialchars($user['email']     ?? '');
$nav_courses   = intval($user['courses']             ?? 0);
$nav_hours     = intval($user['hours']               ?? 0);
$nav_certs     = intval($user['certificates']        ?? 0);
$nav_joined    = isset($user['created_at'])
                    ? date('Y/m/d', strtotime($user['created_at']))
                    : '—';

$current = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar" id="mainNavbar" style="direction: ltr;">

    <div class="nav-right" style="direction: ltr;">
      <i class="fa-solid fa-book-open logo-icon"></i>
      <span class="logo">My Academy</span>
    </div>

    <div class="nav-center" style="direction: ltr;">
      <a href="../users/home.php"     class="<?= $current === 'home.php'    ? 'active' : '' ?>">Home</a>
      <a href="../sessions/session.php" class="<?= $current === 'session.php' ? 'active' : '' ?>">Courses</a>
      <a href="../users/dashboard.php" class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    </div>

    <div class="nav-left" style="direction: ltr;">

      <a href="../users/profile.php" class="nav-icon-btn profile-btn-icon" title="Profile">
          <i class="fa-solid fa-user"></i>
      </a>

      <a href="../users/logout.php" class="nav-icon-btn logout-btn-icon" title="Logout"
         onclick="return confirm('Do you want to logout?')">
          <i class="fa-solid fa-right-from-bracket"></i>
      </a>

    </div>

  </nav>

