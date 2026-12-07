<?php
// Include header (if applicable)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Cyber Cafe Management</title>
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

        header h1 {
            font-size: 3rem;
            color:rgb(235, 223, 223);
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            animation: fadeIn 2s ease-out;
        }

        /* About Section */
        .about-section {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 1.5s forwards ease-out;
        }

        .about-section h2 {
            font-size: 2rem;
            color: #2e3a87;
            margin-bottom: 15px;
            animation: fadeInLeft 1s ease-out;
        }

        .about-section p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            opacity: 0;
            animation: fadeIn 2s 0.5s forwards ease-out;
        }

        /* Features List */
        .features-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-top: 30px;
        }

        .feature {
            width: 45%;
            background-color: #e0e0e0;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s 1s forwards ease-out;
        }

        .feature h3 {
            color: #333;
            font-size: 1.3rem;
        }

        .feature p {
            font-size: 1rem;
            color: #555;
        }

        /* Mission Section */
        .mission {
            background-color: #2e3a87;
            color: white;
            padding: 40px;
            border-radius: 8px;
            margin-top: 40px;
            opacity: 0;
            animation: fadeIn 2s 1.5s forwards ease-out;
        }

        .mission h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            animation: fadeInUp 1.5s ease-out;
        }

        .mission p {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* Contact Info */
        .contact-info {
            text-align: center;
            padding: 30px;
            background-color: #ff4c4c;
            color: white;
            margin-top: 50px;
            border-radius: 8px;
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 1.5s 2s forwards ease-out;
        }

        .contact-info h3 {
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .contact-info p {
            font-size: 1.1rem;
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

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .features-list {
                flex-direction: column;
                align-items: center;
            }

            .feature {
                width: 80%;
            }

            .contact-info {
                font-size: 1rem;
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
            <h1>About Us</h1>
        </header>

        <!-- About Section -->
        <section class="about-section">
            <h2>Welcome to Our Cyber Cafe</h2>
            <p>We are a modern cyber cafe offering fast internet access, comfortable working spaces, and a wide range of services such as printing, scanning, and gaming. Our goal is to provide a high-quality, reliable experience for all of our customers.</p>
        </section>

        <!-- Key Features -->
        <section class="features-list">
            <div class="feature">
                <h3>Real-Time User Monitoring</h3>
                <p>Track usage and manage time efficiently to ensure all customers get fair access to resources.</p>
            </div>
            <div class="feature">
                <h3>Flexible Billing System</h3>
                <p>Our CCMS provides automatic billing based on time, usage, and services like printing or scanning.</p>
            </div>
            <div class="feature">
                <h3>Customer Profiles</h3>
                <p>Store and manage customer details, preferences, and past usage to provide personalized service.</p>
            </div>
            <div class="feature">
                <h3>Secure & Fast Internet</h3>
                <p>Enjoy high-speed internet connections with top-level security to protect your data and privacy.</p>
            </div>
        </section>

        <!-- Our Mission -->
        <section class="mission">
            <h3>Our Mission</h3>
            <p>Our mission is to offer an efficient, secure, and enjoyable experience for our customers. We aim to create a welcoming environment where people can connect, work, learn, and play with ease and comfort.</p>
        </section>

        <!-- Contact Info -->
        <section class="contact-info">
            <h3>Contact Us</h3>
            <p>If you have any questions or suggestions, feel free to contact us!</p>
            <p>Email: <a href="mailto:info@cybercafe.com" style="color: #fff;">info@cybercafe.com</a></p>
            <p>Phone: +1 234 567 8901</p>
            <p>Address: 123 Cyber Street, Tech City, Country</p>
        </section>
    </div>

</body>
</html>

<?php
// Include footer (if applicable)
include('footer.php');
?>