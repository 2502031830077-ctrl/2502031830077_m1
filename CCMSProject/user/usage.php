<?php
session_start();
// Sample Data (Replace with Database Query)
$computerID = 5;
$startTime = "2025-02-05 08:00:00";
$currentTime = date("Y-m-d H:i:s"); // Get real-time current time
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usage Page - Cyber Cafe</title>
    <style>
        /* General Background and Page Styling */
        @keyframes gradientRotate {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Rajdhani', sans-serif;
            background: linear-gradient(135deg, #f00057, #6a11cb);
            background-size: 400% 400%;
            animation: gradientRotate 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
            overflow: hidden;
        }

        /* Usage Container */
        .usage-container {
            background: rgba(0, 0, 0, 0.8);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.8);
            text-align: center;
            width: 400px;
            border: 2px solid rgba(0, 255, 255, 0.6);
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(10px);
        }

        .usage-container:hover {
            box-shadow: 0 0 30px rgba(0, 255, 255, 1);
            transform: scale(1.05);
        }

        /* Usage Data Styling */
        .usage-data {
            margin-bottom: 1rem;
            font-size: 1.3rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 8px;
            border-left: 4px solid #0ff;
            transition: 0.3s;
            animation: fadeIn 2s ease-in-out;
        }

        .usage-data:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Fade-In Animation */
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Button Styling */
        .action-button {
            background: linear-gradient(90deg, #00ccff, #00ffcc);
            color: #000;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1.3rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 4px 10px rgba(0, 255, 255, 0.7);
        }

        .action-button:hover {
            background: linear-gradient(90deg, #00ffcc, #00ffcc);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 255, 255, 1);
        }

    </style>
</head>
<body>

    <!-- Usage Page Container -->
    <div class="usage-container">
        <h2>Welcome to Your Usage Page</h2>

        <!-- User Usage Data -->
        <div class="usage-data">
            <p><strong>Computer ID:</strong> <?php echo $computerID; ?></p>
            <p><strong>Start Time:</strong> <?php echo $startTime; ?></p>
            <p><strong>Current Time:</strong> <span id="current-time"><?php echo $currentTime; ?></span></p>
            <p><strong>End Time:</strong> <span id="end-time">Still using</span></p>
        </div>

        <button class="action-button" onclick="logout()">Logout</button>
    </div>

    <script>
        // Function to update the current time
        function updateTime() {
            let now = new Date();
            let formattedTime = now.getFullYear() + "-" +
                ("0" + (now.getMonth() + 1)).slice(-2) + "-" +
                ("0" + now.getDate()).slice(-2) + " " +
                ("0" + now.getHours()).slice(-2) + ":" +
                ("0" + now.getMinutes()).slice(-2) + ":" +
                ("0" + now.getSeconds()).slice(-2);

            document.getElementById('current-time').textContent = formattedTime;
        }

        // Function to handle logout and set end time
        function logout() {
            let now = new Date();
            let formattedEndTime = now.getFullYear() + "-" +
                ("0" + (now.getMonth() + 1)).slice(-2) + "-" +
                ("0" + now.getDate()).slice(-2) + " " +
                ("0" + now.getHours()).slice(-2) + ":" +
                ("0" + now.getMinutes()).slice(-2) + ":" +
                ("0" + now.getSeconds()).slice(-2);

            document.getElementById('end-time').textContent = formattedEndTime;

            // Redirect after setting end time
            setTimeout(() => {
                window.location.href = 'logout.php';
            }, 1000);
        }

        // Update time every second
        setInterval(updateTime, 1000);
        updateTime(); // Initial call to set time immediately
    </script>
</body>
</html>