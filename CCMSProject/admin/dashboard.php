<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styledas.css"> <!-- Link to your CSS file -->
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            background-color: #fff;
            transition: all 0.3s ease-in-out;
        }

        /* Header */
        header {
    background: rgba(0, 0, 0, 0.8);
    padding: 15px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 5%;
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
}

header h1 {
    font-size: 28px;
}

nav ul {
    list-style: none;
    display: flex;
}

nav ul li {
    margin-left: 20px;
}

nav ul li a {
    color: white;
    text-decoration: none;
    font-size: 18px;
}

nav ul li a:hover {
    text-decoration: underline;
}

        /* Main Content Area */
        .main-content {
            margin-left: 220px;
            padding: 20px;
            flex: 1;
            transition: all 0.3s ease;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table th,
        table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
            font-size: 16px;
        }

        table th {
            background-color: #3498db;
            color: white;
            text-transform: uppercase;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
            transform: scale(1.02);
            transition: all 0.3s ease;
        }

        table td a {
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        table td a:hover {
            color: #e74c3c;
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
            }

            nav {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            table {
                font-size: 14px;
            }

            header {
                text-align: left;
                padding-left: 20px;
            }
        }
    </style>
</head>
<body>

<div class="dashboard">
    <header>
        <h1>Admin Dashboard</h1>
    </header>
    
    <nav>
        <ul>
            <h1>  cyber cafe<h1>
            <li><a href="adminhome.php">Home</a></li>
            <li><a href="dashbord.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="employeesmanagement.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="adminlogout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>

    </nav>
    
    <section class="main-content">
        <h2>User Data</h2>
        <table id="userTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>User name</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $cnn = mysqli_connect("localhost", "root", "", "cyberacafe");

                    if (!$cnn) {
                        die("Database connection failed: " . mysqli_connect_error());
                    }

                    $qry = "SELECT * FROM users";
                    $result = $cnn->query($qry);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row["User_Id"]}</td>
                                    <td>{$row["UserName"]}</td>
                                    <td>{$row["UserName"]}</td>
                                    <td>{$row["Email"]}</td>
                                    <td>{$row["Status"]}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No users found</td></tr>";
                    }

                    $cnn->close();
                ?>
            </tbody>
        </table>
    </section>
</div>

<script src="script.js"></script> <!-- Link to your JavaScript file -->
</body>
</html>