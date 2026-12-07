<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe Subscription Plans</title>
    <style>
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
    padding: 20px;
}

.subscription-plans {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    flex-wrap: wrap; /* Allow plans to wrap on smaller screens */
}

.plan {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 22%;
    text-align: center;
    margin-bottom: 20px; /* Add some margin for spacing */
}

.plan h2 {
    color: #4CAF50;
    font-size: 24px;
}

.plan p {
    color: #555;
    font-size: 16px;
}

.price {
    font-size: 28px;
    color: #4CAF50;
    margin-top: 10px;
}

.subscribe-btn {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 20px;
    transition: background-color 0.3s ease;
}

.subscribe-btn:hover {
    background-color: #45a049;
}

footer {
    background-color: #333;
    color: white;
    text-align: center;
    padding: 15px 0;
    position: relative;
    width: 100%;
}

.add-ons {
    background-color: #f1f1f1;
    padding: 15px;
    border-radius: 8px;
    margin-top: 30px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

        @media (max-width: 768px) {
        .subscription-plans {
        flex-direction: column;
        align-items: center;
    }

        .plan {
        width: 80%; /* Adjust the width on smaller screens */
        margin-bottom: 20px;
    }
}

    </style>
</head>
<body>
    <header>
        <h1>Cyber Café Subscription Plans</h1>
        <p>Unlimited internet, gaming, and more!</p>
    </header>

    <!-- Navigation Bar -->
    <div class="navbar">
    <h1>Cyber Cafe</h1>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="subscription.php">Subscription</a></li>
            <li><a href="setting.php">Settings</a></li>
        </ul>
    </div>


    <div class="container">
        <div class="subscription-plans">
            <!-- Basic Plan -->
            <div class="plan">
                <h2>Basic Plan</h2>
                <p>10 hours/month, basic PCs</p>
                <p>Free basic printing (up to 20 pages)</p>
                <p>Perfect for casual users</p>
                <div class="price">$10/month</div>
                <button class="subscribe-btn" ><a href="basic.php">Subscribe Now</a></button>
            </div>

            <!-- Standard Plan -->
            <div class="plan">
                <h2>Standard Plan</h2>
                <p>30 hours/month, high-performance PCs</p>
                <p>Free premium printing (up to 50 pages)</p>
                <p>5% discount on snacks</p>
                <div class="price">$25/month</div>
                <button class="subscribe-btn"><a href="standard.php">Subscribe Now</a></button>
            </div>

            <!-- Premium Plan -->
            <div class="plan">
                <h2>Premium Plan</h2>
                <p>Unlimited internet usage</p>
                <p>Free printing and 10% snack discount</p>
                <p>Exclusive event access</p>
                <div class="price">$45/month</div>
                <button class="subscribe-btn"><a href="premium.php">Subscribe Now</a></button>
            </div>

            <!-- VIP Plan -->
            <div class="plan">
                <h2>VIP Plan</h2>
                <p>Unlimited internet and PC usage</p>
                <p>VIP access to workstations</p>
                <p>20% discount on all services</p>
                <div class="price">$75/month</div>
                <button class="subscribe-btn"><a href="vip.php">Subscribe Now</a></button>
            </div>
        </div>

        <!-- Add-ons Section -->
        <div class="add-ons">
            <h3>Additional Add-ons</h3>
            <ul>
                <li>Extra Hours: $2/hour</li>
                <li>Premium Gaming Seats: $5/day</li>
                <li>Special Event Access: $10/event</li>
            </ul>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Cyber Café | All Rights Reserved</p>
    </footer>

    <script>
        // You can replace this with an actual form or payment integration if needed
        function handleSubscription(plan) {
            alert('You have selected the ' + plan + ' Plan!');
        }
    </script>
</body>
</html>
