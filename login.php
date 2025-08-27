<?php
session_start();

if (isset($_SESSION['welcome'])) {
    echo "<script>alert('" . $_SESSION['welcome'] . "');</script>";
    unset($_SESSION['welcome']);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .back {
            width: 65px;
            height: 65px;
            top: 31px;
            right: 62px;
            border-radius: 70px;
            background-color: #f4f4f4;
            position: fixed;
            backdrop-filter: blur(10px);
        }

        .fa-house {
            color: #56a1c1;
            position: relative;
            top: 10px;
            right: -10px;

            font-size: 39px;
        }

        img {
            width: 1346px;
            height: 640px;
            width: 100%;

        }

        .main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }

        .box {
            display: flex;
            flex-direction: column;
            padding: 46px;
            /* background: white; */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 346px;
            position: absolute;
            border: 3px solid #a2c7d5;
            backdrop-filter: blur(0px);
            max-width: 400px;
            width: 90%;
            top: 115px;
        }

        .remember {
            position: relative;
            top: -5px;
        }

        .box h2 {
            /* text-align: center;
            margin-bottom: 20px;
            color: #000;
            background-color: white;
            width: 100%;
            height: 100%;
            justify-items: flex-start;
            position: relative;
            top: 0px;
            border-radius: 0px 0px; */
            text-align: center;
            margin-bottom: 20px;
            color: #000;
            background-color: #a2c7d5;
            width: 100%;
            height: 100%;
            justify-items: flex-start;
            position: relative;
            top: -47px;
            border-radius: 43px 0px;
        }

        .box label {
            margin-bottom: 5px;
        }

        .box input {
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .check {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn {
            margin-top: 15px;
            padding: 10px;
            background: rgb(66, 113, 124);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            width: 64px;

        }

        .btn:hover {
            background: rgb(247, 249, 250);
            transform: scale(1.5);
            color: rgb(32, 32, 110);
            font-weight: bold;

        }
    </style>
</head>

<body>
    <img
        src="https://media.istockphoto.com/id/1779070756/photo/two-university-students-walk-down-campus-stairs.jpg?s=612x612&w=0&k=20&c=N7d2_6_aoPReJd9b6fUMG9xWwEj-yX9UG-qjdcIxws0=">
    <div class="back">
        <a href="index.html"><i class="fa-solid fa-house"></i></a></a>
    </div>

    <div class="main">
        <form action="backend/loginconfig.php" method="post">

            <div class="box">
            <h2>Login</h2>
          

            <label for="email">Email</label>
            <input type="text" id="email"  name="email"  placeholder="Enter Your email....">

            <label for="password">Password</label>
            <input type="password"   name="password" id="password" placeholder="Enter password">

           

            <div class="field">
                <center> <button class="btn">Login</button></center>
            </div>

            <div class="dontHave">
                Dont  have an account? <a href="signUp.php">sign up</a>
            </div>
            
        </div>
        </form>
    </div>


</body>

</html>