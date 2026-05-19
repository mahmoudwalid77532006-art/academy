<?php
require("db.php");

$title = $_POST['title'];
$description = $_POST['description'];
$price = $_POST['price'];
$level = $_POST['level'];

$image_name = $_FILES['image']['name'];
$tmp_name = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp_name, "uploads/" . $image_name);

$query = "INSERT INTO courses (title, description, price, level, image)
          VALUES ('$title','$description','$price','$level','$image_name')";

mysqli_query($conn, $query);

header("Location: courses.php");
?>