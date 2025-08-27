<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = trim($_POST['role'] ?? ''); 

    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        echo "All fields are required.";
        exit(); 
    }

 $insert = "INSERT INTO users (name, email, password, role) 
               VALUES ('$name', '$email', '$password', '$role')";

    if (mysqli_query($conn, $insert)) {
        header("Location: ../index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
