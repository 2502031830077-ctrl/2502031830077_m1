<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cyber Cafe</title>
    <style>
        /* Combined CSS Styles */
        @keyframes gradientRotate {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes animate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes animate2 {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(-360deg); }
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f00057, #6a11cb);
            background-size: 400% 400%;
            animation: gradientRotate 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
            overflow: hidden;
        }

        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-content {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
            position: relative;
            overflow: hidden;
        }

        .login-content::before, .login-content::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            width: calc(100% + 4px);
            height: calc(100% + 4px);
            background: linear-gradient(45deg, #00ffff, #00ccff, #0099cc, #006699, #003366, #000033);
            z-index: -1;
            animation: animate 20s linear infinite;
            border-radius: 20px;
        }

        .login-content::after {
            animation: animate2 20s linear infinite;
            opacity: 0.5;
        }

        .login-content h1 {
            font-size: 2.5rem;
            color: #fff;
            text-shadow: 0 0 10px #00ffff, 0 0 20px #00ccff;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #fff;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            transition: border-color 0.3s ease, background 0.3s ease;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-group input:focus {
            border-color: #00ffff;
            background: rgba(255, 255, 255, 0.3);
            outline: none;
            box-shadow: 0 0 10px #00ccff;
        }

        .login-btn {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease, background 0.3s ease;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            box-shadow: 0 0 5px #00ccff;
        }

        .error-message {
            color: #ff4444;
            font-weight: bold;
            margin-top: 1rem;
        }

        .forgot-password a {
            color: #6a11cb;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #2575fc;
        }
    </style>

    <script type="text/javascript">
        function validation() {
            var mail = document.getElementById('txtemail').value;
            var password = document.getElementById('txtpwd').value;
            var isValid = true;

            document.getElementById('error').innerHTML = "";
            document.getElementById('errorpass').innerHTML = "";

            if (mail == "") {
                document.getElementById('error').innerHTML = "*Please enter Email ID";
                isValid = false;
            }
            if (password == "") {
                document.getElementById('errorpass').innerHTML = "*Please enter Password";
                isValid = false;
            }
            return isValid;
        }
    </script>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-content">
            <h1>Login</h1>
            <form action="" method="post" onsubmit="return validation()">
                <div class="form-group">
                    <label>User Name</label>
                    <input type="text" name="txt" id="txt" placeholder="Enter User Name">
                    <div id="error" class="error-message"></div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="txtpwd" id="txtpwd" placeholder="Enter Password">
                    <div id="errorpass" class="error-message"></div>
                </div>
                <div class="form-group">
                    <p class="forgot-password">
                        <a href="adminforgotpwd.php">Forgot Password?</a>
                    </p>
                </div>
                <button class="login-btn" type="submit" name="btnsubmit"><a href="index.php">Sign In</a></button>
            </form>
            
            <?php if (isset($error)): ?>
                <p class="error-message"><?php echo $error; ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
/* PHP code remains the same */
?>