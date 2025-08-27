<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Unauthorized access.";
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = ($_POST['title']);
    $content = ($_POST['content']);

    if (!empty($_POST['id'])) {
        $id = ($_POST['id']);
        $sql = "UPDATE about_us SET title='$title', content='$content' WHERE id=$id";
    } 
    else {
        $sql = "INSERT INTO about_us (title, content) VALUES ('$title', '$content')";
    }
    if ($conn->query($sql) === TRUE) {
        header('Location: ../about_us.php');
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'add') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $stmt = $conn->prepare("INSERT INTO about_us (title, content) VALUES (?, ?)");
    $stmt->bind_param( $title, $content);
    $stmt->execute();
    header('Location: ../about_us.php');

}

