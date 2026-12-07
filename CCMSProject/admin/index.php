<?php
session_start();
require_once 'db.php'; // Include the database connection

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: employeelogin.php'); // Redirect to login page if not logged in
    exit;
}

// Query to fetch users from the database
$query = "SELECT Employees_Id, Role, Email,Phone_Number,adminname,Password FROM employees";
$result = $conn->query($query);

if (!$result) {
    // If the query failed, display an error message
    die("Error executing query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> <!-- Font Awesome for Icons -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background-color: #2c3e50;
            padding-top: 20px;
            transition: all 0.3s;
        }

        .sidebar h2 {
            color: #ecf0f1;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            text-align: center;
            margin: 15px 0;
        }

        .sidebar ul li a {
            color: #ecf0f1;
            text-decoration: none;
            font-size: 18px;
            padding: 10px 20px;
            display: block;
            transition: background-color 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #3498db;
            color: #fff;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #3498db;
            color: #fff;
            padding: 10px;
        }

        .search-bar input {
            padding: 8px;
            margin-right: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .search-bar button {
            padding: 8px 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .quick-stats {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
        }

        .quick-stats .stat {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 23%;
            transition: all 0.3s;
        }

        .quick-stats .stat:hover {
            transform: translateY(-10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .quick-stats .stat h3 {
            margin: 0;
            font-size: 18px;
        }

        .quick-stats .stat p {
            font-size: 24px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
            transform: scale(1.02);
            transition: all 0.3s;
        }

        table th {
            background-color: #3498db;
            color: white;
        }

        .action-buttons a {
            padding: 5px 10px;
            text-decoration: none;
            color: #fff;
            background-color: #e74c3c;
            border-radius: 5px;
            margin: 0 5px;
            transition: background-color 0.3s;
        }

        .action-buttons a:hover {
            background-color: #c0392b;
        }

        footer {
            text-align: center;
            margin-top: 30px;
            background-color: #3498db;
            color: white;
            padding: 10px;
        }

    </style>
</head>
<body>
    <!-- Side Navigation Bar -->
    <div class="sidebar">
        <h2>Cyber Cafe Admin</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="employeemanagement.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="seats.php"><i class="fas fa-chair"></i> Seats</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <header>
            <span>Admin Dashboard</span>
           
        </header>

        <h1>Users List</h1>

        <!-- Search Bar -->
        <div class="search-bar">
            <input type="text" id="search" placeholder="Search users...">
            <button onclick="searchUsers()">Search</button>
        </div>

        <!-- Quick Stats Section -->
        <div class="quick-stats">
            <div class="stat">
                <h3>Total Users</h3>
                <p>150</p>
            </div>
            <div class="stat">
                <h3>Active Users</h3>
                <p>120</p>
            </div>
            <div class="stat">
                <h3>Inactive Users</h3>
                <p>30</p>
            </div>
            <div class="stat">
                <h3>Today's Earnings</h3>
                <p>$500</p>
            </div>
        </div>

        <!-- Users Table -->
        <table>
            <thead>
                <tr>
                    <th>Employees_Id</th>
                    <th>Email</th>
                    <th>Phone_Number</th>
                    <th>Role</th>
                    <th>Password</th>
                    <th>adminname</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Display each user in the table
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['Employees_Id'] . "</td>";
                    echo "<td>" . $row['Email'] . "</td>";
                    echo "<td>" . $row['Phone_Number'] . "</td>";
                    echo "<td>" . $row['Role'] . "</td>";
                    echo "<td>" . $row['Password'] . "</td>";
                    echo "<td>" . $row['adminname'] . "</td>";

                    echo "<td class='action-buttons'>
                            <a href='edit_users.php?id=" . $row['Employees_Id'] . "'><i class='fas fa-edit'></i> Edit</a>
                            <a href='delete_users.php?id=" . $row['Employees_Id'] . "'><i class='fas fa-trash'></i> Delete</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- User Activity Logs -->
        <div class="activity-logs">
            <h2>Recent User Activities</h2>
            <ul>
                <li>User John Doe logged in at 10:00 AM</li>
                <li>User Jane Doe updated profile at 11:30 AM</li>
                <li>User Alice booked a session at 12:00 PM</li>
                <li>User Bob logged out at 1:00 PM</li>
            </ul>
        </div>

        <!-- Footer -->
        <footer>
            &copy; Cyber Cafe Management System. All rights reserved.
        </footer>
    </div>

    <script>
        function searchUsers() {
            const searchValue = document.getElementById('search').value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                if (name.includes(searchValue) || email.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>

</body>
</html>