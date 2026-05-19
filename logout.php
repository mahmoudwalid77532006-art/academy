<?php
session_start();

// مسح كل بيانات الـ session
session_unset();
session_destroy();

// رجوع لصفحة اللوجن
header("Location: index.php");
exit();
?>