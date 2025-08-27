<?php
session_start();
include 'connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    if (empty($email) || empty($password)) {
        echo "All fields are required.";
        exit();
    }

    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        
        if ($password === $row['password']) {  
      
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];  
$_SESSION['welcome'] = "Welcome, " . $row['name'] . " (" . $row['role'] . ")!";

        
            header("Location: ../index.php");
            exit();
        } else {
            echo "Wrong password. <a href='../login.html'>Try again</a>";
        }
    } else {
        echo "Email not found. <a href='../login.html'>Try again</a>";
    }
}
?>
