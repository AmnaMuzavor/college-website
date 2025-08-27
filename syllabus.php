<?php
session_start();
include 'backend/connect.php';
$result = $conn->query("SELECT * FROM syllabus");
// $_SESSION['role'] = 'teacher'; 
// echo "Your Role: " . ($_SESSION['role'] ?? 'none');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Syllabus</title>
    <link rel="stylesheet" href="aboutStyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
        function showaddform() {
            var form = document.getElementById('addform');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>

</head>
<body>
    <header style="background: #2c3e50; color: white; width: 100%; padding: 20px 0; text-align: center;">
        <a href="index.php" style="color:white;"><i class="fas fa-home home-icon"></i></a>
        <h1>SYLLABUS</h1>
        <p>GET ON THE TOP</p>
    </header>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher'): ?>
        <button class="addbutton" onclick="showaddform()"><i class="fa-solid fa-plus"></i> ADD</button>


   <div id="addform">
         <form method="POST" action="backend/syllabusbackend.php" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add">
    <input type="text" name="subject" placeholder="Subject" required><br>
    <textarea name="details" placeholder="Details" required></textarea><br>

    <input type="file" name="syllabusFile" required><br>

    <button type="submit">Save</button>
</form>
   </div>

    <?php endif; ?>

    <div class="container">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="content">
                <h2><?= htmlspecialchars($row['subject']) ?></h2>
                <p><?= nl2br(htmlspecialchars($row['details'])) ?></p>

                <?php if (!empty($row['file'])): ?>
                    <p>
                        <a href="uploads/<?= urlencode($row['file']) ?>" target="_blank" style="color:blue;">
                            <i class="fa-solid fa-file-arrow-down"></i> Download Syllabus
                        </a>
                    </p>
                <?php endif; ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher'): ?>
                    <form method="POST" action="backend/syllabusbackend.php" onsubmit="return confirm('Are you sure you want to delete this syllabus?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="deletebutton"><i class="fa-solid fa-trash"></i> </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <footer>
        <p>&copy; 2025 EduSphere. All Rights Reserved</p>
    </footer>
</body>
</html>
