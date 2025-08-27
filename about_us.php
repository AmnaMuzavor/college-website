<?php
session_start();

// $_SESSION['role'] = 'admin';

include 'backend/connect.php';

$result = $conn->query("SELECT * FROM about_us");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="aboutStyle.css"> 
    <script>
        function showEditForm(id) {
            var form = document.getElementById('editform' + id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
        function showaddform() {
            var form = document.getElementById('addform');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</head>
<body>
    <header style="background: #2c3e50; color: white; width: 100%; padding: 20px 0; text-align: center;">
        <a href="index.php"><i class="fas fa-home home-icon"></i></a>
        <h1>About Us</h1>
        <p>Shaping the Future of Learning</p>
    </header>

    <?php
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        echo "<button class='addbutton' onclick=\"showaddform()\"><i class='fa-solid fa-plus'></i> ADD</button>";
        echo "<div id='addform' style='display:none; margin-top:10px;'>";
        echo "<form method='POST' action='backend/aboutbackend.php'>";
        echo "<input type='hidden' name='action' value='add'>";
        echo "<input type='text' name='title' placeholder='Title' required><br>";
        echo "<textarea name='content' rows='4' placeholder='Content' required></textarea><br>";
        // echo "<br><button class='editbutton'><i class='fa-regular fa-pen-to-square'></i></button>";
                            echo "<button type='submit'>Save</button>";

        echo "</form>";
        echo "</div>";
    }
    ?>

    <div class="container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='content'>";
                echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
                echo "<p>" . htmlspecialchars($row['content']) . "</p>";

                if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                    echo "<button class='editbutton' onclick=\"showEditForm(" . $row['id'] . ")\"><i class='fa-solid fa-pen'></i></button>";
                    echo "<div id='editform" . $row['id'] . "' style='display:none; margin-top:10px;'>";
                    echo "<form method='POST' action='backend/aboutbackend.php'>";
                    echo "<input type='hidden' name='id' value='" . $row['id'] . "'>";
                    echo "<input type='text' name='title' value='" . htmlspecialchars($row['title']) . "' required><br>";
                    echo "<textarea name='content' rows='4' required>" . htmlspecialchars($row['content']) . "</textarea><br>";
                    echo "<button type='submit'>Save</button>";
                    echo "</form>";
                    echo "</div><br><br>";
                }

                echo "</div>";
            }
        } else {
            echo "<p>No cards found.</p>";
        }

    

        ?>
    </div>

    <footer>
        <h3>Contact Us</h3>
        <p>Email: edusphere@gmail.com</p>
        <p>Contact: 123456789</p>
        <p>Address: Near KTC Bus Stand, Farmagudi, Ponda - Goa</p>
        <p>&copy; 2025 EduSphere. All Rights Reserved</p>
    </footer>
</body>
</html>
