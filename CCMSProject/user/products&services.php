<?php
// Database Connection
$cnn = mysqli_connect("localhost", "root", "", "cyberacafe");

// Check connection
if (!$cnn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch services
$qry = "SELECT * FROM service";
$result = $cnn->query($qry);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe - Products & Services</title>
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
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            color: #333;
            margin: 0;
            padding: 0;
            height: 100%;
            animation: gradientBG 8s ease infinite;
            overflow-y: scroll;  /* Enable scroll bar for the entire page */
        }

        header {
            background-color: #333;
            color: white;
            padding: 10px 20%;
            text-align: center;
            z-index: 999; /* To make sure header text stays above other content */
        }

        .navbar {
            width: 100%;
            background: rgba(0, 0, 0, 0.8);
            padding: 5px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;  /* Change position to relative for scrolling behavior */
        }

        .navbar h1 {
            font-size: 28px;
            color: red;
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

        /* Service Container */
        .service-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        /* Service Cards */
        .service-card {
            background: white;
            color: black;
            width: 280px;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .service-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 5px;
        }

        .service-card h2 {
            font-size: 22px;
            margin: 15px 0;
        }

        .service-card p {
            font-size: 16px;
            color: #333;
            padding: 10px 0;
        }

        /* Hover Effect */
        .service-card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .service-container {
                flex-direction: column;
                align-items: center;
            }

            .service-card {
                width: 90%;
            }
        }

    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <h1>Our Products & Services</h1>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="setting.php">Settings</a></li>
        </ul>
    </div>

    <div class="service-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Create a link to the order page, passing the service Id in the URL
                echo "<div class='service-card'>
                        <a href='order.php?service_id={$row["Id"]}'>
                            <img src='image/{$row["image"]}' alt='{$row["Id"]}'>
                            <h2>{$row["Id"]}</h2>
                            <p>{$row["Snaks"]}</p>
                            <p>{$row["Drinks"]}</p>
                        </a>
                      </div>";
            }
        } else {
            echo "<p>No services available</p>";
        }

        // Close connection
        $cnn->close();
        ?>
    </div>

</body>
</html>
<?php include_once("footer.php"); ?>
