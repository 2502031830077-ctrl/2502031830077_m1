<?php
session_start();

// Sample dynamic content for "Learn More"
$services = [
    "High-speed internet for uninterrupted browsing and gaming",
    "Affordable pricing with flexible payment options",
    "Special packages for students, gamers, and business professionals",
    "Comfortable workstations and private rooms for meetings or calls",
    "Free snacks and drinks available for our premium members"
];

$testimonials = [
    ["name" => "Sarah", "feedback" => "Best place to work and chill with friends. The internet speed is amazing!"],
    ["name" => "John", "feedback" => "Perfect for gaming and getting work done. Love the private booths!"]
];

$pricing = [
    "Day Pass" => "$5 per hour",
    "Weekly Membership" => "$20 for 7 days",
    "Monthly Membership" => "$60 for 30 days"
];
$faqs = [
    ["question" => "Do you offer gaming services?", "answer" => "Yes, we offer high-speed internet and gaming PCs with popular games."],
    ["question" => "Can I book a workstation in advance?", "answer" => "Yes, we offer online reservations for workstations, available via our website."],
    ["question" => "Are snacks and drinks free?", "answer" => "Snacks and drinks are free for our premium members, and available at affordable prices for others."]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe - Learn More</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(45deg, #ff7e5f, #feb47b, #6a11cb, #2575fc, #ff5733, #c70039);
            background-size: 600% 600%;
            animation: gradientBG 8s ease infinite;
            color: #f0f6fc;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            width: 80%;
            max-width: 960px;
            text-align: left;
            padding: 2rem;
            background: rgba(13, 17, 21, 0.85);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            margin-top: 30px;
            animation: fadeIn 1s ease-in-out;
        }

        h1, h3 {
            text-align: center;
            transform: scale(1.1);
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .image-gallery img {
            max-width: 30%;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease-in-out;
        }

        .image-gallery img:hover {
            transform: scale(1.1);
        }

    </style>
</head>
<body>

    <div class="container">
        <h1>Learn More About Cyber Café XYZ</h1>
        <p>We offer the best environment for work, play, and relaxation. Learn more about our services, pricing, and why our customers love us!</p>

        <h3>Our Services</h3>
        <ul>
            <?php foreach ($services as $service): ?>
                <li><?php echo $service; ?></li>
            <?php endforeach; ?>
        </ul>

        <div class="pricing-table">
            <h3>Our Pricing</h3>
            <table>
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pricing as $package => $price): ?>
                        <tr>
                            <td><?php echo $package; ?></td>
                            <td><?php echo $price; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

       
       

        <h3>Customer Testimonials</h3>
        <div class="testimonial">
            <?php foreach ($testimonials as $testimonial): ?>
                <blockquote>
                    "<?php echo $testimonial['feedback']; ?>" <br>
                    <strong>- <?php echo $testimonial['name']; ?></strong>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>