<?php
session_start();

// Default values for demo purposes
$currentUsername = "currentUser";
$currentEmail = "user@example.com";
$currentPhone = "1234567890";

// Initialize message and type
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture form data
    if (isset($_POST['save_changes'])) {
        // Handle settings update
        $newUsername = $_POST['username'];
        $newPassword = $_POST['password'];
        $confirmPassword = $_POST['confirm-password'];
        $newEmail = $_POST['email'];
        $newPhone = $_POST['phone'];
        $theme = $_POST['theme'];

        // Dummy logic to simulate changes
        if ($newPassword === $confirmPassword) {
            // Simulate password change success
            $message = "Password changed successfully!";
            $messageType = "success";
        } else {
            // If passwords do not match, show error message
            $message = "Passwords do not match!";
            $messageType = "error";
        }

        // Save theme preference in session
        $_SESSION['theme'] = $theme;
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $messageType;
    } elseif (isset($_POST['logout'])) {
        // Handle logout
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}

// Get the current theme from session (default to light if not set)
$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'light';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe Management - Settings</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body and Container Styling */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 0;
            height: 100%;
            transition: background-color 0.3s ease, color 0.3s ease;
            overflow-y: scroll;  /* Enable scroll bar for the entire page */

        }

        /* Light theme */
        body.light {
            background-color: #f4f4f4;
            color: #333;
        }

        /* Dark theme */
        body.dark {
            background-color: #333;
            color: white;
        }

        /* Blue theme */
        body.blue {
            background-color: #007bff;
            color: white;
        }

        .navbar {
    width: 100%;
    background: rgba(30, 170, 12, 0.8);
    padding: 5px 15%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;  /* Change position to relative for scrolling behavior */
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
    background:rgb(219, 52, 66);
    transform: scale(1.1);
}

        /* Settings Container */
        .settings-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        /* Settings Item */
        .settings-item {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        /* Button Styling */
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        .logout-btn {
            background-color: #dc3545;
            margin-top: 10px;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body class="<?php echo $theme; ?>">

    <div class="settings-container">
        <h1>Settings</h1>

    <!-- Navigation Bar -->
    <div class="navbar">
            <ul class="nav-links">
                <li><a href="home.php">Home</a></li>
                <li><a href="subscription.php">Subscription</a></li>
                <li><a href="products&services.php">Services</a></li>
            </ul>
    </div>


        <!-- Show message if any -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message_type']; ?>">
                <?php echo $_SESSION['message']; ?>
            </div>
            <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
        <?php endif; ?>

        <form action="settings.php" method="POST">
            <div class="settings-item">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo $currentUsername; ?>" required>
            </div>

            <div class="settings-item">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter new password" required>
            </div>

            <div class="settings-item">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm new password" required>
            </div>

            <div class="settings-item">
                <label for="theme">Select Theme</label>
                <select name="theme" id="theme" onchange="changeTheme(this.value)">
                    <option value="light" <?php echo ($theme == 'light') ? 'selected' : ''; ?>>Light</option>
                    <option value="dark" <?php echo ($theme == 'dark') ? 'selected' : ''; ?>>Dark</option>
                    <option value="blue" <?php echo ($theme == 'blue') ? 'selected' : ''; ?>>Blue</option>
                </select>
            </div>

            <div class="settings-item">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $currentEmail; ?>" required>
            </div>

            <div class="settings-item">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo $currentPhone; ?>" required>
            </div>

            <div class="settings-item">
                <button type="submit" name="save_changes"><a href="#">Save Changes</a></button>
            </div>
        </form>

        <!-- Logout Form with Submit Button -->
        <form action="setting.php" method="POST">
            <div class="settings-item">
                <button type="submit" name="logout" class="logout-btn"><a href="logout.php">Logout</a></button>
            </div>
        </form>
    </div>

    <script>
        // Change the theme on the fly and update the session theme
        function changeTheme(theme) {
            document.body.className = theme;  // Change the theme of the page
            // Make an AJAX request to save the theme preference in the session
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "settings.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.send("theme=" + theme); // Send the theme change to the server
        }
    </script>

</body>
</html>
