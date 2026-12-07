<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cyberacafe"; // change this to your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assuming the user ID is available. You can replace it with a session variable or get it dynamically.
$user_id = 10; // Replace this with the logged-in user ID

// SQL query to fetch user history
$sql = "SELECT * FROM history WHERE user_id = $user_id ORDER BY session_start DESC";
$result = $conn->query($sql);

// Check if the query was successful
if ($result === false) {
    die("Error in SQL query: " . $conn->error); // Output the error if query fails
}

// Query to get the user's name (assuming a 'users' table exists)
$user_query = "SELECT name FROM users WHERE id = $user_id";
$user_result = $conn->query($user_query);
$user_name = '';
if ($user_result && $user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
    $user_name = $user_data['name'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User History - Cyber Cafe Management</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            transition: background-color 0.3s ease-in-out;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-out;
        }
        h1 {
            text-align: center;
            color: #333;
            font-size: 2em;
            margin-bottom: 20px;
        }
        .user-info {
            font-size: 1.2em;
            color: #555;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            animation: slideUp 1s ease-out;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            transition: background-color 0.3s ease;
        }
        th {
            background-color: #4CAF50;
            color: white;
            text-transform: uppercase;
        }
        td {
            background-color: #f9f9f9;
        }
        tr:hover td {
            background-color: #e2f7e0;
        }
        .no-history {
            text-align: center;
            font-size: 1.5em;
            color: #777;
            animation: fadeIn 2s ease-out;
        }

        /* Keyframe animations */
        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        @keyframes slideUp {
            0% { transform: translateY(30px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .service-badge {
            background-color: #4CAF50;
            color: white;
            padding: 3px 10px;
            border-radius: 5px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>User Session History</h1>

    <?php
    // Display the user name
    if ($user_name) {
        echo "<div class='user-info'>Welcome, $user_name! Here's your session history:</div>";
    } else {
        echo "<div class='user-info'>Welcome, User!</div>";
    }

    // Check if there are results and display them
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>user id</th><th>Session Start</th><th>Session End</th><th>Duration</th><th>Services Used</th></tr>";
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['user_id'] . "</td>";
            echo "<td>" . $row['session_start'] . "</td>";
            echo "<td>" . $row['session_end'] . "</td>";
            echo "<td>" . $row['duration'] . "</td>";
            echo "<td><span class='service-badge'>" . $row['services_used'] . "</span></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p class='no-history'>No history available.</p>";
    }

    // Close the connection
    $conn->close();
    ?>
</div>

</body>
</html>