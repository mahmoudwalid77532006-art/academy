<?php
session_start();
include "connect.php";

// If user is already logged in, redirect to home page
if (isset($_SESSION['id'])) {
    header("Location: home.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = ($_POST["email"]);
    $password = ($_POST["password"]);

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare ($conn,$sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

     if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {
            $_SESSION["id"] = $user["id"];
            header("Location: home.php");
            exit();
        } else {
            echo "Wrong password";
        }
    } else {
        echo "Email does not exist";
    }

}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Login - My Academy</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <div class="form">
       
    <form method="POST" action="index.php">
         <div class="formcont ">
            <h3>Login</h3>
            <p>Welcome back to My Academy</p>
        </div>
        
        <div class="mb-3 ">
            <i class="fa-solid fa-envelope text-light "></i>
            <label for="exampleInputEmail1" class="form-label text-light" >Email Address</label>
            <input type="email" class="form-control int" name="email" placeholder="Your@email.com" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        
        <div class="mb-3">
            <i class="fa fa-lock"></i>
            <label for="exampleInputPassword1" class="form-label text-light">Password</label>
            <input type="password" class="form-control int" name="password" placeholder=".............." id="exampleInputPassword1">
        </div>
        
        <div class="btn">
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
        
        <div class="logcreat">
           <p>Don't have an account?</p> 
           <a href="creat_acount.php ">Create Account</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>

