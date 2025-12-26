<?php
include 'db.php';

if (isset($_POST['name'])) {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn,
        "INSERT INTO students (name, email, course)
         VALUES ('$name', '$email', '$course')"
    );

    header("Location: index.php");
    exit();
}
?>
