<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Cyber Cafe Management</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional: External CSS -->
    <style>
        /* General Styles */
        body {
    font-family: Arial, sans-serif;
    background-color: #f7f7f7;
    color: #333;
    margin: 0;
    padding: 0;
    height: 100%;
    overflow-y: scroll;  /* Enable scroll bar for the entire page */
}

header {
    background-color: #333;
    color: white;
    padding: 5px 10%;
    text-align: center;
    z-index: 999; /* To make sure header text stays above other content */
}

.navbar {
    width: 90%;
    background: rgba(0, 0, 0, 0.8);
    padding: 5px 5%;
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
            background: #3498db;
            transform: scale(1.1);
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 50px 0;
        }

        header h1 {
            font-size: 3rem;
            color: #ff6f61;
            text-shadow: 2px 2px 12px rgba(0, 0, 0, 0.2);
            animation: fadeIn 2s ease-out;
        }

        /* Feedback Form */
        .feedback-form {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 1.5s forwards;
        }

        .feedback-form h2 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .feedback-form input, .feedback-form textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .feedback-form input[type="submit"] {
            background-color: #ff6f61;
            color: white;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .feedback-form input[type="submit"]:hover {
            background-color: #ff4b39;
        }

        .feedback-form label {
            font-size: 1rem;
            color: #555;
            margin-bottom: 5px;
            display: inline-block;
        }

        /* Success/Error Message Styles */
        .message {
            text-align: center;
            font-size: 1.2rem;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .message.success {
            background-color: #28a745;
            color: white;
        }

        .message.error {
            background-color: #dc3545;
            color: white;
        }

        /* Animation Keyframes */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 90%;
            }

            .feedback-form input, .feedback-form textarea {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
         <!-- Navigation Bar -->
         <div class="navbar">
        <h1>Cyber Cafe</h1>
            <ul class="nav-links">
                <li><a href="home.php">Home</a></li>
                <li><a href="aboutus.php">About Us</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
                <li><a href="feedback.php">Feedback</a></li>
                <li><a href="setting.php">Settings</a></li>
            </ul>
    </div>

    <div class="container">
        <!-- Header -->
        <header>
            <h1>We Value Your Feedback</h1>
            <p>Let us know how we can improve your experience!</p>
        </header>

        <!-- Feedback Form Section -->
        <section>
            <div class="feedback-form">
                <h2>Submit Your Feedback</h2>

                <!-- Feedback Form -->
                <form action="submit_feedback.php" method="POST">
                    <label for="name">Your Name</label>
                    <input type="text" name="name" id="name" placeholder="Your name" required>

                    <label for="email">Your Email</label>
                    <input type="email" name="email" id="email" placeholder="Your email" required>

                    <label for="rating">Rating</label>
                    <select name="rating" id="rating" required>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Good</option>
                        <option value="3">3 - Average</option>
                        <option value="2">2 - Below Average</option>
                        <option value="1">1 - Poor</option>
                    </select>

                    <label for="comments">Your Feedback</label>
                    <textarea name="comments" id="comments" rows="6" placeholder="Write your feedback here..." required></textarea>

                    <input type="submit" value="Submit Feedback">
                </form>
            </div>

            <!-- Success/Error Message -->
            <?php if (isset($_GET['status'])): ?>
                <div class="message <?php echo $_GET['status'] == 'success' ? 'success' : 'error'; ?>">
                    <?php echo $_GET['status'] == 'success' ? 'Thank you for your feedback!' : 'Something went wrong, please try again.'; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

</body>
</html>
