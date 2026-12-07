<!DOCTYPE html>
<html>
<head>
    <title>My Cybercafe Site</title>
    <style>
        /* Basic styling - you'll likely want to expand on this */
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
        }
        h1{
            color:black;
        }
        header {
            background-color: #f0f0f0;
            padding: 1em;
            text-align: center;
        }
        nav {
            background-color: #333;
            color: white;
            padding: 0.5em;
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            text-align: center; /* Center the navigation items */
        }
        nav li {
            display: inline; /* Make list items horizontal */
            margin: 0 1em; /* Add some spacing between items */
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 0.5em 1em; /* Add padding around the links */
        }
         main {
            padding: 20px;
        }
        footer {
            background-color: #333;
            color: white;
            padding: 1em;
            text-align: center;
            position: fixed; /* Fixed footer */
            left: 0;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to My Cybercafe</h1>
        <nav>
            <ul>
                <li><a href="adminhome.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="employeemanagement.php">Employee Management</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>