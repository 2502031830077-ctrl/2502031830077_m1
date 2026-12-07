<?php 
include_once("header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9; /* Background color */
        }

        /* Dashboard Container */
        .dashboard {
            display: flex;
            min-height: 50vh;
            flex-direction: column;
            background-color: #fff;
            transition: all 0.3s ease-in-out;
        }

        header {
            background-color: #3498db; /* Color updated */
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            margin: 0;
            font-size: 32px;
            text-transform: uppercase;
            font-weight: bold;
        }

        /* Sidebar */
        nav {
            width: 220px;
            background-color: #333;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 20px;
            box-shadow: 2px 0px 5px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        nav ul {
            list-style-type: none;
            padding-left: 0;
        }

        nav ul li {
            padding: 15px 20px;
            text-align: left;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            display: block;
            font-size: 18px;
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #575757;
            transform: scale(1.05);
        }

        /* Main Content Area */
        .main-content {
            margin-left: 240px;
            padding: 20px;
            flex: 1;
            transition: all 0.3s ease;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .userTable {
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
        }

        table th, table td {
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
            transition: background-color 0.3s ease, transform 0.3s ease;
            transform: scale(1.02);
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

        /* Button Styling */
        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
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
        <h1>Admin Home Page</h1>
    </header>

    <div class="main-content">
        <h2>User Data</h2>

        <table border="1">
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Email</th>
                <th>Name</th>
                <th>Status</th>
                <th>Date Registered</th>
            </tr>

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
                            <td>{$row["Password"]}</td>
                            <td>{$row["Email"]}</td>
                            <td>{$row["Name"]}</td>
                            <td>{$row["Status"]}</td>
                            <td>{$row["Data_Registered"]}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No users found</td></tr>";
            }

            $cnn->close();
            ?>
        </table>
    </div>

</div>

</body>
</html>

<?php
include_once("footer.php");
?>