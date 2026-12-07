
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe Management System</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Body Styling */
        body {
            background: linear-gradient(45deg, #ff7e5f, #feb47b, #6a11cb, #2575fc, #ff5733, #c70039);
            background-size: 600% 600%;
            animation: gradientBG 8s ease infinite;
            color: white;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Navigation Bar */
        .navbar {
            width: 100%;
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 5%;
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

        /* Header Section */
        .header {
            margin-top: 120px;
            text-align: center;
            width: 100%;
        }

        .header h1 {
            font-size: 48px;
            text-transform: uppercase;
            animation: bounceIn 1.5s ease-in-out;
        }

        .header h3 {
            font-size: 24px;
            color: #f5f5f5;
            animation: fadeIn 1.5s ease-in-out;
        }

        /* Content Section */
        .content {
            max-width: 600px;
            text-align: center;
            padding: 100px;
            animation: fadeIn 2s ease-in-out;
        }

        .infoBtn {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            border: none;
            padding: 15px 25px;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s, background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .infoBtn:hover {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            transform: scale(1.2) rotate(-3deg);
        }

        /* Hidden Info */
        #moreInfo {
            display: none;
            margin-top: 30px;
            text-align: center;
            animation: fadeInUp 1.5s ease-out;
        }

        /* Animations */
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.5); }
            50% { opacity: 1; transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <h1>Cyber Cafe</h1>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="subscription.php">Subscription</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="setting.php">Settings</a></li>
        </ul>
    </div>

    <!-- Header Section -->
    <div class="header">
        <h1>Welcome to Cyber Cafe</h1>
        <?php
        if (isset($_SESSION['user_id'])) {
            echo "<h3>Welcome, " . $_SESSION['username'] . "!</h3>";
        } else {
            echo "<h3>Experience high-speed internet and a comfortable working environment!</h3>";
        }
        ?>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>Our Services</h2>
        <p>We provide fast and secure internet, excellent working space, and friendly customer service. Whether you need a quick web session or a productive workday, we have the tools for your success!</p>

    </div>

    <div id="moreInfo">
        <p>We offer secure browsing, printing, scanning, and online services to enhance your work efficiency. Visit us for the best experience!</p>
    </div>

    <script>
        function showInfo() {
            document.getElementById("moreInfo").style.display = "block";
        }
    </script>

</body>
</html>
