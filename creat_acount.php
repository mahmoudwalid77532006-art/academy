<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Register - My Academy</title>
        <link rel="stylesheet" href="../css/crstyle.css">

</head>
<body>
    <div class="content">
        <div class="form">
       <?php
if (isset($_SESSION['message'])):
?>
    <div class="alert alert-<?php echo $_SESSION['msg_type']; ?>">
        <?php echo $_SESSION['message']; ?>
    </div>
<?php
    unset($_SESSION['message']);
    unset($_SESSION['msg_type']);
endif;
?>
    <form action="register.php" method="post">
         <div class="formcont ">
            <h3>Create New Account</h3>
            <p>Join thousands of students worldwide</p>
        </div>
        
        <div class="mb-3 ">
            <i class="fa fa-user"></i>
            <label for="exampleInputEmail1" class="form-label text-light" >Username</label>
            <input type="text" class="form-control int" name="username" placeholder="John Doe" id="exampleInputEmail1" aria-describedby="emailHelp">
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
        
        <div class="mb-3">
            <i class="fa fa-lock"></i>
            <label for="exampleInputPassword1" class="form-label text-light">Confirm Password</label>
            <input type="password" class="form-control int" name="confirm_password" placeholder=".............." id="exampleInputPassword1">
        </div>
        
        <div class="btn">
            <button type="submit" class="btn btn-primary">Create Account</button>
        </div>
        
        <div class="logcreat">
           <p>Already have an account?</p> 
           <a href="index.php">Login</a>
        </div>
    </form>
</div></div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>

