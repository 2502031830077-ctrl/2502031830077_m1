<?php
// Database Connection
$cnn = mysqli_connect("localhost", "root", "", "cyberacafe");

if (!$cnn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch the service details using the service_id passed in the URL
if (isset($_GET['service_id'])) {
    $service_id = $_GET['service_id'];

    $qry = "SELECT * FROM service WHERE Id = '$service_id'";
    $result = $cnn->query($qry);

    if ($result->num_rows > 0) {
        $service = $result->fetch_assoc();
    } else {
        echo "Service not found.";
        exit;
    }
} else {
    echo "Invalid service ID.";
    exit;
}

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seat_number = $_POST['seat_number'];
    $pc_number = $_POST['pc_number'];
    $quantity = $_POST['quantity'];
    $comments = $_POST['comments'];

    // Validate inputs
    if (empty($seat_number) || empty($pc_number) || empty($quantity)) {
        echo "<p>Please fill in all required fields.</p>";
    } else {
        // Insert order into the database (create an `orders` table in your DB first)
        $order_query = "INSERT INTO orders (service_id, seat_number, pc_number, quantity, comments) 
                        VALUES ('$service_id', '$seat_number', '$pc_number', '$quantity', '$comments')";
        if ($cnn->query($order_query) === TRUE) {
            echo "<p>Order placed successfully!</p>";
        } else {
            echo "<p>Error placing order: " . $cnn->error . "</p>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Service - Cyber Cafe</title>
    <style>
        /* Basic styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            color: #333;
            padding: 40px;
        }

        .order-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
        }

        .order-container h1 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .order-container img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .order-container form {
            display: flex;
            flex-direction: column;
            margin-top: 20px;
        }

        .order-container input, .order-container textarea, .order-container button {
            padding: 10px;
            margin-bottom: 10px;
            font-size: 1rem;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .order-container button {
            background-color: #3498db;
            color: white;
            cursor: pointer;
        }

        .order-container button:hover {
            background-color: #2980b9;
        }

    </style>
</head>
<body>

<div class="order-container">
    <h1>Order Service: <?php echo $service['Id']; ?></h1>
    <img src="image/<?php echo $service['image']; ?>" alt="Service Image">

    <p><strong>Snacks:</strong> <?php echo $service['Snaks']; ?></p>
    <p><strong>Drinks:</strong> <?php echo $service['Drinks']; ?></p>

    <h3>Place Your Order</h3>
    <form action="order.php?service_id=<?php echo $service['Id']; ?>" method="POST">
        <label for="seat_number">Seat Number:</label>
        <input type="text" name="seat_number" id="seat_number" required>

        <label for="pc_number">PC Number:</label>
        <input type="text" name="pc_number" id="pc_number" required>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required min="1">

        <label for="comments">Comments (Optional):</label>
        <textarea name="comments" id="comments" rows="4"></textarea>

        <button type="submit">Place Order</button>
    </form>
</div>

</body>
</html>

<?php
// Close connection
$cnn->close();
?>
