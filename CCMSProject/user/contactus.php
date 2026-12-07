<?php 
// Include header (if applicable)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Cyber Cafe Management</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional: External CSS -->
    <style>
        /* Custom Cursor Styles */
        body {
            cursor: none;
            overflow-x: hidden;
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


        .cursor-dot {
            position: fixed;
            width: 15px;
            height: 15px;
            background: linear-gradient(45deg, #ff69b4, #9370db, #00bfff);
            border-radius: 50%;
            pointer-events: none;
            mix-blend-mode: difference;
            z-index: 9999;
            transition: transform 0.2s, opacity 0.2s;
        }

        .cursor-trail {
            position: fixed;
            width: 10px;
            height: 10px;
            background: linear-gradient(45deg, #ff69b4, #9370db, #00bfff);
            border-radius: 50%;
            pointer-events: none;
            mix-blend-mode: difference;
            z-index: 9998;
            transition: all 0.3s ease-out;
        }

        @keyframes sparkle {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(2); opacity: 0; }
        }

        .cursor-sparkle {
            position: fixed;
            width: 20px;
            height: 20px;
            background: rgba(255,255,255,0.5);
            border-radius: 50%;
            animation: sparkle 0.4s forwards;
            pointer-events: none;
        }
        /* orignail css  */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #333;
            background: linear-gradient(45deg, #ff7e5f, #feb47b, #6a11cb, #2575fc, #ff5733, #c70039);
            background-size: 600% 600%;
            animation: gradientBG 8s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 60px 0;
        }

        header {
            text-align: center;
            margin-bottom: 50px;
            animation: fadeInUp 1.5s ease-out;
        }

        header h1 {
            font-size: 3rem;
            color: #ff6f61;
            text-shadow: 2px 2px 12px rgba(0, 0, 0, 0.2);
            animation: bounceIn 2s ease-out;
        }

        header p {
            font-size: 1.2rem;
            color: #555;
            animation: fadeInUp 2s ease-out;
        }

        /* Contact Form */
        .contact-form {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 1.5s forwards;
        }

        .contact-form h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .contact-form input[type="submit"] {
            background-color: #ff6f61;
            color: white;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .contact-form input[type="submit"]:hover {
            background-color: #ff4b39;
            transform: scale(1.05);
        }

        .contact-form label {
            font-size: 1rem;
            color: #555;
            margin-bottom: 5px;
            display: inline-block;
        }

        /* Contact Info Section */
        .contact-info {
            margin-top: 60px;
            text-align: center;
            font-size: 1.2rem;
            color: #333;
            animation: fadeInUp 2s ease-out;
        }

        .contact-info p {
            margin: 15px 0;
        }

        .contact-info a {
            color: #ff6f61;
            text-decoration: none;
        }

        /* Success/Error Message Styles */
        .message {
            text-align: center;
            font-size: 1.2rem;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            animation: fadeIn 1.5s ease-out;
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

        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.5); }
            50% { opacity: 1; transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 90%;
            }

            .contact-form input, .contact-form textarea {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
<div class="cursor-dot"></div>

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
            <h1>Contact Us</h1>
            <p>We are here to assist you! Get in touch with us for any queries.</p>
        </header>

        <!-- Contact Form Section -->
        <section>
            <div class="contact-form">
                
        <!-- Map -->

            <div class="contact-form">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345093745!2d144.9537353153211!3d-37.81627944202159!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf5776d7f65b542e6!2sMelbourne%2C+Australia!5e0!3m2!1sen!2s!4v1612964032570!5m2!1sen!2s"
                    width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
          
                <!-- Contact Form -->
                <form action="submit_contact.php" method="POST">
                    <label for="name">Your Name</label>
                    <input type="text" name="name" id="name" placeholder="Your name" required>

                    <label for="email">Your Email</label>
                    <input type="email" name="email" id="email" placeholder="Your email" required>

                    <label for="subject">Subject</label>
                    <input type="text" name="subject" id="subject" placeholder="Subject" required>

                    <label for="message">Your Message</label>
                    <textarea name="message" id="message" rows="6" placeholder="Write your message here..." required></textarea>

                    <input type="submit" value="Submit Message">
                </form>
            </div>

            <!-- Success/Error Message -->
            <?php if (isset($_GET['status'])): ?>
                <div class="message <?php echo $_GET['status'] == 'success' ? 'success' : 'error'; ?>">
                    <?php echo $_GET['status'] == 'success' ? 'Thank you for contacting us! We will get back to you soon.' : 'Something went wrong, please try again.'; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Contact Information -->
        <section class="contact-info">
            <h3>Our Contact Information</h3>
            <p><strong>Email:</strong> <a href="mailto:info@cybercafe.com">info@cybercafe.com</a></p>
            <p><strong>Phone:</strong> +1 234 567 8901</p>
            <p><strong>Address:</strong> 123 Cyber Street, Tech City, Country</p>
        </section>
    </div>
    <script>
        // Custom Cursor Logic
        const cursorDot = document.querySelector('.cursor-dot');
        const trails = [];
        const trailCount = 12;

        // Create trail elements
        for (let i = 0; i < trailCount; i++) {
            const trail = document.createElement('div');
            trail.className = 'cursor-trail';
            document.body.appendChild(trail);
            trails.push({
                element: trail,
                x: 0,
                y: 0,
                delay: i * 0.03
            });
        }

        // Sparkle effect
        function addSparkle() {
            const sparkle = document.createElement('div');
            sparkle.className = 'cursor-sparkle';
            sparkle.style.left = ${cursorDot.offsetLeft}px;
            sparkle.style.top = ${cursorDot.offsetTop}px;
            document.body.appendChild(sparkle);
            setTimeout(() => sparkle.remove(), 400);
        }

        let lastMove = Date.now();
        document.addEventListener('mousemove', (e) => {
            // Update cursor position
            cursorDot.style.left = ${e.clientX - 7}px;
            cursorDot.style.top = ${e.clientY - 7}px;

            // Update trails with physics-like effect
            trails.forEach((trail, index) => {
                setTimeout(() => {
                    const diffX = e.clientX - trail.x;
                    const diffY = e.clientY - trail.y;
                    
                    trail.x += diffX * 0.2;
                    trail.y += diffY * 0.2;
                    
                    trail.element.style.left = ${trail.x - 5}px;
                    trail.element.style.top = ${trail.y - 5}px;
                    trail.element.style.opacity = 1 - (index / trailCount);
                    trail.element.style.transform = scale(${1 - (index / trailCount)});
                }, index * 10);
            });

            // Random sparkles
            if (Date.now() - lastMove > 50) {
                addSparkle();
                lastMove = Date.now();
            }
        });

        // Hover effects
        document.querySelectorAll('a, button, .action-buttons a').forEach(element => {
            element.addEventListener('mouseenter', () => {
                cursorDot.style.transform = 'scale(2.5)';
                cursorDot.style.background = 'linear-gradient(45deg, #ff0000, #ff69b4, #9370db)';
            });

            element.addEventListener('mouseleave', () => {
                cursorDot.style.transform = 'scale(1)';
                cursorDot.style.background = 'linear-gradient(45deg, #ff69b4, #9370db, #00bfff)';
            });
        });

        // Idle animation
        setInterval(() => {
            if (!document.querySelector(':hover')) {
                cursorDot.style.transform = scale(${1 + Math.sin(Date.now() / 500) * 0.3});
            }
        }, 50);

        // Original Search Function
        function searchUsers() {
            const input = document.getElementById('search');
            const filter = input.value.toUpperCase();
            const table = document.querySelector('table');
            const tr = table.getElementsByTagName('tr');

            for (let i = 0; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let match = false;
                
                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        if (td[j].textContent.toUpperCase().indexOf(filter) > -1) {
                            match = true;
                            break;
                        }
                    }
                }
                
                tr[i].style.display = match ? '' : 'none';
            }
        }
    </script>
</body>
</html>

<?php
// Include footer (if applicable)
include('footer.php');
?>