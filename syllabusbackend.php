<?php
session_start();
include 'connect.php';

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $subject = $_POST['subject'];
    $details = $_POST['details'];

   
    $uploadDir = '../uploads/';

  
    $originalName = basename($_FILES['syllabusFile']['name']);
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);

    $uniqueName = uniqid('syllabus_', true) . '.' . $extension;

    $targetPath = $uploadDir . $uniqueName;


    if (move_uploaded_file($_FILES['syllabusFile']['tmp_name'], $targetPath)) {
       
        $stmt = $conn->prepare("INSERT INTO syllabus (subject, details, file) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $subject, $details, $uniqueName);
        $stmt->execute();
    } else {
        echo "File upload failed!";
    }

    header("Location: ../syllabus.php");
    exit;
}

if ($action === 'delete') {
    $id = $_POST['id'];

   
    $stmt = $conn->prepare("SELECT file FROM syllabus WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($filename);
    $stmt->fetch();
    $stmt->close();

    if ($filename && file_exists("../uploads/$filename")) {
        unlink("../uploads/$filename");
    }

   
    $stmt = $conn->prepare("DELETE FROM syllabus WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: ../syllabus.php");
    exit;
}
?>
