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
            background-color: #111;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
            margin: 0;
            overflow: hidden;
            animation: backgroundAnimation 6s infinite alternate;
        }

        @keyframes backgroundAnimation {
            0% { background-color: #111; }
            50% { background-color: #1a1a1a; }
            100% { background-color: #111; }
        }

        /* Logout container styles */
        .logout-container {
            background-color: rgba(0, 0, 0, 0.8);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            width: 400px;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.8);
            animation: slideIn 1.5s ease-out forwards;
        }

        @keyframes slideIn {
            0% {
                transform: translateY(-100%);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        h2 {
            color: #0ff;
            font-size: 2rem;
            margin-bottom: 1rem;
            animation: glowText 1.5s infinite alternate;
        }

        @keyframes glowText {
            0% { text-shadow: 0 0 10px #0ff, 0 0 20px #0ff; }
            100% { text-shadow: 0 0 20px #0ff, 0 0 30px #0ff; }
        }

        p {
            font-size: 1.2rem;
            color: #fff;
            animation: fadeIn 1.5s ease-in-out;
        }

        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        .action-button {
            background: #0ff;
            color: #000;
            padding: 1rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease;
            box-shadow: 0 0 5px #0ff;
            animation: bounceButton 1.5s infinite alternate;
        }

        @keyframes bounceButton {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .action-button:hover {
            transform: scale(1.1);
            background: #00ccff;
        }

        .action-button:active {
            transform: scale(1);
            background: #0099cc;
        }

    </style>
</head>
<body>
    <div class="logout-container">
        <h2>Logging You Out...</h2>
        <p>We are logging you out of your session. Please wait...</p>
        <button class="action-button" onclick="window.location.href='login.php'">Go to Login</button>
    </div>

    <script>
        // Redirect after 3 seconds (to allow the animation to play)
        setTimeout(function() {
            window.location.href = 'login.php'; // Redirect to the login page
        }, 3000); // 3 seconds delay to allow the fade-out effect
    </script>
</body>
</html>