<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe Management System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Base Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .navbar {
            width: 90%;
            background: rgba(0, 0, 0, 0.8);
            padding: 5px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .navbar h1 {
            font-size: 28px;
            color: white;
        }

        .nav-links {
            list-style: none;
            display: flex;
        }

        .nav-links li {
            margin-left: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s, transform 0.3s;
        }

        .nav-links a:hover {
            background: #3498db;
            transform: scale(1.1);
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            font-size: 48px;
            text-transform: uppercase;
            animation: fadeIn 2s ease-in-out;
        }

        .header h3 {
            font-size: 24px;
            color: #f5f5f5;
            animation: slideIn 2s ease-in-out;
        }

        .menu {
            text-align: center;
            margin: 30px;
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        .menu a {
            color: #ffffff;
            font-size: 18px;
            text-decoration: none;
            background-color: #007BFF;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .menu a:hover {
            background-color: #0056b3;
        }

        .content {
            max-width: 600px;
            text-align: center;
            animation: fadeIn 2s ease-in-out 1s;
        }

        /* Keyframe Animations */
        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            0% {
                transform: translateY(-20px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Cyber Cafe</h1>
        <h3>Experience high-speed internet and comfortable working environment!</h3>
    </div>

    <div class="navbar">
        <h1>Cyber Cafe</h1>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="setting.php">Settings</a></li>
        </ul>
    </div>


    <div id="moreInfo" style="display:none; margin-top: 30px; text-align: center;">
        <h3>Why Choose Us?</h3>
        <p>Our cyber cafe offers modern computers with the latest software, unlimited internet, snacks, and a relaxed environment. Whether you're here for work, gaming, or socializing, we have it all!</p>
    </div>

    

</body>
</html>