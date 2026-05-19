<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? '');
    $email    = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm  = $_POST["confirm_password"] ?? '';

    /* ========= التحقق من البيانات ========= */
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $_SESSION['message'] = "من فضلك املأ جميع الحقول";
        $_SESSION['msg_type'] = "danger";
        header("Location: creat_acount.php");
        exit;
    }

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)
    ) {
        $_SESSION['message'] = "الإيميل غير صحيح، يجب أن يكون @gmail.com";
        $_SESSION['msg_type'] = "danger";
        header("Location: creat_acount.php");
        exit;
    }

    if ($password !== $confirm) {
        $_SESSION['message'] = "كلمتا المرور غير متطابقتين";
        $_SESSION['msg_type'] = "danger";
        header("Location: creat_acount.php");
        exit;
    }

    if (strlen($password) < 8) {
        $_SESSION['message'] = "كلمة المرور يجب ألا تقل عن 8 أحرف";
        $_SESSION['msg_type'] = "danger";
        header("Location: creat_acount.php");
        exit;
    }

    /* ========= تشفير كلمة المرور ========= */
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    /* ========= التحقق من الإيميل ========= */
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        $_SESSION['message'] = "الإيميل مستخدم بالفعل";
        $_SESSION['msg_type'] = "danger";
        header("Location: creat_acount.php");
        exit;
    }
    mysqli_stmt_close($check);

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users 
    (name, email, password, courses, certificates, hours, completed_courses)
    VALUES (?, ?, ?, 0, 0, 0, 0)"
);
mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed);
    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        $_SESSION['id'] = $new_id;
        $_SESSION['username'] = $username;
        $_SESSION['message'] = "تم إنشاء الحساب بنجاح 🎉";
        $_SESSION['msg_type'] = "success";
        header("Location: home.php");
    } else {
        $_SESSION['message'] = "حدث خطأ أثناء إنشاء الحساب ❌";
        $_SESSION['msg_type'] = "danger";
        header("Location: creat_acount.php");
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

header("Location: creat_acount.php");
exit;
?>