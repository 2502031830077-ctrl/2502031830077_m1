<?php

session_start();



// Destroy the session to log out the user

session_destroy();

?>



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Logout - Cyber Cafe Management</title>

    <style>

        /* Base page styling */

        body {

            font-family: 'Arial', sans-serif;

            background: linear-gradient(135deg,rgb(144, 80, 255),rgb(71, 105, 255)); /* Warm gradient background */

            display: flex;

            justify-content: center;

            align-items: center;

            height: 100vh;

            color: #fff;

            margin: 0;

            overflow: hidden;

            animation: backgroundAnimation 10s infinite alternate; /* Background color change */

        }



        @keyframes backgroundAnimation {

            0% { background:rgb(109, 80, 255); }

            25% { background:rgb(71, 117, 255); }

            50% { background:rgb(64, 144, 255); }

            75% { background:rgb(74, 0, 212); }

            100% { background:rgb(80, 121, 255); }

        }



        /* Logout container styles */

        .logout-container {

            background-color: rgba(255, 255, 255, 0.9); /* Light semi-transparent background */

            padding: 2.5rem;

            border-radius: 15px;

            text-align: center;

            width: 400px;

            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);

            animation: fadeIn 2s ease-in-out; /* Fade in the container */

        }



        @keyframes fadeIn {

            0% { opacity: 0; }

            100% { opacity: 1; }

        }



        h2 {

            color: #ff4081; /* Vibrant pinkish-red */

            font-size: 2.5rem;

            margin-bottom: 1rem;

            animation: glowText 1.5s infinite alternate; /* Glowing text effect */

        }



        @keyframes glowText {

            0% { text-shadow: 0 0 10pxrgb(105, 64, 255), 0 0 20pxrgb(64, 124, 255), 0 0 30pxrgb(64, 166, 255); }

            100% { text-shadow: 0 0 20pxrgb(64, 255, 226), 0 0 40pxrgb(64, 236, 255), 0 0 60pxrgb(64, 172, 255); }

        }



        p {

            font-size: 1.2rem;

            color: #333; /* Dark text color for contrast */

            margin-bottom: 1.5rem;

        }



        .action-button {

            background-color: #00bcd4; /* Bright cyan */

            color: white;

            padding: 1.2rem 2.5rem;

            border: none;

            border-radius: 5px;

            font-size: 1.3rem;

            cursor: pointer;

            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.4s ease;

            box-shadow: 0 0 20px rgba(0, 188, 212, 0.4);

            animation: bounceButton 1s infinite alternate; /* Bounce effect for the button */

        }



        @keyframes bounceButton {

            0%, 100% { transform: translateY(0); }

            50% { transform: translateY(-10px); }

        }



        .action-button:hover {

            background-color: #008c99; /* Darker cyan on hover */

            transform: scale(1.05);

            box-shadow: 0 0 30px rgba(0, 188, 212, 0.7);

        }



        .action-button:active {

            background-color: #006f7c; /* Even darker cyan when clicked */

            transform: scale(1);

            box-shadow: 0 0 10px rgba(0, 188, 212, 0.6);

        }

    </style>

</head>

<body>

    <div class="logout-container">

        <h2>Logging You Out...</h2>

        <p>We are logging you out of your session. Please wait...</p>

        <button class="action-button" onclick="window.location.href='employeelogin.php'">Go to Login</button>

    </div>



    <script>

        // Redirect after 3 seconds (to allow the animation to play)

        setTimeout(function() {

            window.location.href = 'employeelogin.php'; // Redirect to the login page

        }, 10000); // 3 seconds delay to allow the fade-out effect

    </script>

</body>

</html>