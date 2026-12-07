<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trendy Registration - Cyber Cafe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Overall Styling */
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: #222;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* Gradient Background Animation */
        .background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, #ff007f, #ff7a00, #00bfff, #7b2eeb);
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Stylish Registration Box */
        .registration-box {
            background: rgba(0, 0, 0, 0.7);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            width: 380px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .registration-box h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(45deg, #ff007f, #7b2eeb);
            -webkit-background-clip: text;
            color: transparent;
            animation: textMove 2s ease infinite;
        }

        @keyframes textMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-group {
            margin-bottom: 1.8rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.6rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: #fff;
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            color: #333;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.3);
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 10px #ff007f;
            outline: none;
        }

        .form-group .error {
            color: #ff3d3d;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .register-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, #ff007f, #7b2eeb);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            letter-spacing: 1px;
        }

        .register-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 0, 127, 0.6);
        }

        .register-btn:active {
            transform: translateY(1px);
        }

        .form-footer {
            margin-top: 1.5rem;
            font-size: 1rem;
        }

        .form-footer a {
            color: #7b2eeb;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* Spinner Animation */
        .spinner {
            width: 30px;
            height: 30px;
            border: 4px solid #ff007f;
            border-top: 4px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <script>
        // JavaScript Validation
        function validateForm() {
            const userId = document.getElementById("userId").value;
            const email = document.getElementById("email").value;
            const username = document.getElementById("username").value;
            const password = document.getElementById("password").value;
            const dataRegistered = document.getElementById("dataRegistered").value;
            let valid = true;

            // Reset error messages
            document.getElementById("errorUserId").textContent = "";
            document.getElementById("errorEmail").textContent = "";
            document.getElementById("errorUsername").textContent = "";
            document.getElementById("errorPassword").textContent = "";
            document.getElementById("errorDataRegistered").textContent = "";

            // UserId validation
            if (userId === "") {
                document.getElementById("errorUserId").textContent = "Please enter a User ID.";
                valid = false;
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === "" || !emailRegex.test(email)) {
                document.getElementById("errorEmail").textContent = "Please enter a valid Email.";
                valid = false;
            }

            // Username validation
            if (username === "") {
                document.getElementById("errorUsername").textContent = "Please enter a Username.";
                valid = false;
            }

            // Password validation
            if (password === "") {
                document.getElementById("errorPassword").textContent = "Please enter a Password.";
                valid = false;
            }

            // Data Registered validation
            if (dataRegistered === "") {
                document.getElementById("errorDataRegistered").textContent = "Please select the Data Registered.";
                valid = false;
            }

            return valid;
        }
    </script>
</head>

<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_POST['userId'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $dataRegistered = $_POST['dataRegistered'];

    $conn = mysqli_connect("localhost", "root", "", "cyberacafe");

    if ($conn) {
        $userId = mysqli_real_escape_string($conn, $userId);
        $email = mysqli_real_escape_string($conn, $email);
        $username = mysqli_real_escape_string($conn, $username);
        $password = mysqli_real_escape_string($conn, $password);
        $dataRegistered = mysqli_real_escape_string($conn, $dataRegistered);

        $query = "INSERT INTO users(user_id, email, username, password, data_registered) 
                  VALUES('$userId', '$email', '$username', '$password', '$dataRegistered')";

        if (mysqli_query($conn, $query)) {
            echo "<div class='success-message'>Registration Successful!</div>";
        } else {
            echo "<div class='error-message'>Error: " . mysqli_error($conn) . "</div>";
        }

        mysqli_close($conn);
    } else {
        echo "<div class='error-message'>Database connection failed.</div>";
    }
}
?>

<body>
    <div class="background"></div>
    <div class="registration-box">
        <h1>Join Us Now!</h1>
        <form method="POST" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="userId">User ID</label>
                <input type="text" id="userId" name="userId" placeholder="Enter User ID" />
                <div id="errorUserId" class="error"></div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter Email" />
                <div id="errorEmail" class="error"></div>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter Username" />
                <div id="errorUsername" class="error"></div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter Password" />
                <div id="errorPassword" class="error"></div>
            </div>

            <div class="form-group">
                <label for="dataRegistered">Date Registered</label>
                <input type="datetime-local" id="dataRegistered" name="dataRegistered" />
                <div id="errorDataRegistered" class="error"></div>
            </div>

            <button type="submit" class="register-btn">
            <a href="index.php">Register</a> <span class="spinner" style="display:none;"></span>
            </button>
        </form>
        <div class="form-footer">
            <p>Already have an account? <a href="loginpage.php">Login</a></p>
        </div>
    </div>
</body>
</html>
