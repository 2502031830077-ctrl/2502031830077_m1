<?php

// Start the session

session_start();



// Check if the user is logged in

if (isset($_SESSION['user_id'])) {

    // User is logged in, display their username

    $welcome_message = "<h3 class='fade-in'>Welcome to the Cyber Cafe, " . htmlspecialchars($_SESSION['username']) . "! <span class='neon-text'>⚡</span></h3>";

    $is_logged_in = true;

} else {

    // User is not logged in

    $welcome_message = "<h3 class='fade-in'>Welcome to the Cyber Cafe! <span class='neon-text'>🚀</span></h3>";

    $is_logged_in = false;

}



// Get the current date

$current_date = date('l, F j, Y');



// Simulating the number of available PCs (this could come from a database or live data)

$total_pcs = 10;

$occupied_pcs = 5; // Example data

$available_pcs = $total_pcs - $occupied_pcs;



// Real-time Promotions (this could be stored in a database or be static)

$promotions = [

    "20% off for 3+ hours usage!",

    "15% off on weekdays (Mon-Thurs)",

    "Free printing for first-time users"

];

?>



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cyber Cafe Management System</title>

    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <style>

        body {

            font-family: Arial, sans-serif;

            background-color: #f0f0f0;

            margin: 0;

            padding: 0;

            text-align: center;

        }



        /* Navigation Bar */

        .navbar {

            width: 90%;

            background: rgba(0, 0, 0, 0.8);

            padding: 10px 5%;

            display: flex;

            justify-content: space-between;

            align-items: center;

            z-index: 999;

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

            padding: 10px 20px;

            border-radius: 5px;

            transition: background 0.3s, transform 0.3s;

        }



        .nav-links a:hover {

            background: #3498db;

            transform: scale(1.1);

        }



        /* Header Section */

        .header {

            background-color: #1a1a2e;

            color: white;

            padding: 40px 5px;

            margin-top: 0px; /* Adjusting for the navbar */

        }



        .content {

            padding: 20px;

            text-align: center;

        }



        .services, .promotions {

            display: flex;

            justify-content: space-around;

            margin-top: 20px;

        }



        .service-item, .promotion-item {

            background-color: #ffffff;

            border: 1px solid #ddd;

            padding: 20px;

            width: 30%;

            border-radius: 10px;

        }



        .footer {

            background-color: #1a1a2e;

            color: white;

            padding: 10px;

            text-align: center;

        }



        .neon-text {

            color: #39ff14; /* Neon green color */

        }

    </style>

</head>

<body>



    <!-- Navigation Bar -->

    <div class="navbar">

        <h1>Cyber Cafe</h1>

        <ul class="nav-links">

            <li><a href="index.php">Home</a></li>

            <li><a href="subscription.php">Subscription</a></li>

            <li><a href="products&services.php">Service</a></li>

            <li><a href="aboutus.php">About Us</a></li>

            <li><a href="contactus.php">Contact Us</a></li>

            <li><a href="feedback.php">Feedback</a></li>

            <li><a href="setting.php">Settings</a></li>

        </ul>

    </div>



    <!-- Header Section -->

    <div class="header">

        <h1>Welcome to Cyber Cafe</h1>

        <?php echo $welcome_message; ?>

        <div class="date neon-text fade-in"> <?php echo $current_date; ?> </div>

    </div>



    <!-- Content Section -->

    <div class="content">

        <h2>Current Time: <span id="live-clock" class="neon-text"></span></h2>

        <p>Available PCs: <?php echo $available_pcs; ?> / <?php echo $total_pcs; ?></p>



        <!-- Countdown Timer -->

        <h3>Time Remaining for Special Offer: <span id="countdown-timer"></span></h3>



        <!-- Promotions Section -->

        <div class="promotions">

            <?php foreach ($promotions as $promotion) : ?>

                <div class="promotion-item">

                    <h3>Special Offer</h3>

                    <p><?php echo $promotion; ?></p>

                </div>

            <?php endforeach; ?>

        </div>



        <!-- Services Offered -->

        <div class="services">

            <div class="service-item">

                <h3>Internet Usage</h3>

                <p>Price: $5/hour</p>

                <p>High-speed internet for browsing and work.</p>

            </div>

            <div class="service-item">

                <h3>Gaming</h3>

                <p>Price: $7/hour</p>

                <p>Enjoy the latest games on our high-performance PCs.</p>

            </div>

            <div class="service-item">

                <h3>Printing</h3>

                <p>Price: $0.10/page</p>

                <p>Print your documents at affordable rates.</p>

            </div>

        </div>

    </div>



    <!-- Footer Section -->

    <div class="footer">

        <p>&copy; 2025 Cyber Cafe. All Rights Reserved.</p>

        <p>Contact us at: info@cybercafe.com | Follow us on social media!</p>

    </div>



    <script>

        // Script to update the live clock

        function updateClock() {

            const now = new Date();

            const hours = now.getHours().toString().padStart(2, '0');

            const minutes = now.getMinutes().toString().padStart(2, '0');

            const seconds = now.getSeconds().toString().padStart(2, '0');

            const formattedTime = ${hours}:${minutes}:${seconds};

            document.getElementById("live-clock").textContent = formattedTime;

        }



        // Countdown Timer - Time remaining for the special offer (1 hour from now)

        function updateCountdown() {

            const now = new Date();

            const offerEndTime = new Date(now.getTime() + 60 * 60 * 1000); // 1 hour from now

            const timeRemaining = offerEndTime - now;



            // Calculate hours, minutes, and seconds

            const hours = Math.floor(timeRemaining / (1000 * 60 * 60)).toString().padStart(2, '0');

            const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');

            const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000).toString().padStart(2, '0');



            const formattedTime = ${hours}:${minutes}:${seconds};

            document.getElementById("countdown-timer").textContent = formattedTime;



            // If the countdown reaches zero, display a message

            if (timeRemaining <= 0) {

                document.getElementById("countdown-timer").textContent = "Offer Expired";

            }

        }



        setInterval(updateClock, 1000); // Update the live clock every second

        setInterval(updateCountdown, 1000); // Update the countdown timer every second



        updateClock();  // Call immediately to show the clock

        updateCountdown();  // Call immediately to show the countdown

    </script>



</body>

</html>