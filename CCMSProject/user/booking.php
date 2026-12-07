<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cyberacafe";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get today's date
$today = date('Y-m-d');

// Fetch seat data for today (all seats for the given date)
$sql = "SELECT id, status, date FROM sitting WHERE date = '$today'";
$result = $conn->query($sql);

// Initialize an array to store seat data
$seats = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $seats[] = $row; // Store each seat's id, number, and status
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe Seat Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        /* Seat Layout container */
        .seat-layout {
            display: grid;
            grid-template-columns: repeat(5, 120px); /* 5 seats per row */
            grid-gap: 20px;
            perspective: 1500px; /* Adding a perspective to create depth */
            margin-top: 50px;
            transform-style: preserve-3d;
        }

        /* Realistic Seat Style */
        .seat {
            width: 120px;
            height: 100px;
            border-radius: 15px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            color: white;
            font-weight: bold;
            position: relative;
            background: linear-gradient(135deg, #4caf50, #388e3c); /* Gradient for 3D look */
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2); /* Shadow for depth */
            transform-origin: center;
            text-align: center;
        }

        /* 3D Hover Effect */
        .seat:hover {
            transform: rotateY(15deg) rotateX(15deg) translateZ(30px); /* Rotate and move the seat out */
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3); /* Stronger shadow on hover */
        }

        /* Color for available seats */
        .seat.available {
            background: linear-gradient(135deg, #4caf50, #388e3c);
        }

        /* Color for occupied seats */
        .seat.occupied {
            background: linear-gradient(135deg, #f44336, #d32f2f);
        }

        /* Selected seat color */
        .seat.selected {
            background: linear-gradient(135deg, #2196f3, #1976d2); /* Blue gradient */
            transform: scale(1.2) rotateY(25deg) rotateX(25deg); /* Larger and rotated when selected */
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4); /* Stronger shadow on selected seat */
        }

        /* Booking Form */
        .booking-form {
            display: none;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            z-index: 10;
            width: 300px;
            text-align: center;
        }

        .booking-form input {
            padding: 10px;
            margin: 10px 0;
            width: 100%;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .booking-form button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .booking-form button:hover {
            background-color: #45a049;
        }

        /* Seat Info Popup */
        .seat-info {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            z-index: 10;
            width: 300px;
            text-align: center;
        }

        .seat-info h3 {
            margin-top: 0;
        }

        .seat-info button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .seat-info button:hover {
            background-color: #45a049;
        }

        /* Overlay for seat info popup */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 5;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Cyber Cafe Seat Booking</h1>

        <!-- Display seats in a grid -->
        <div class="seat-layout">
            <?php foreach ($seats as $seat): ?>
                <div class="seat <?= $seat['status'] ?>" 
                     data-seat-id="<?= $seat['id'] ?>" 
                     data-status="<?= $seat['status'] ?>" 
                     data-date="<?= $seat['date'] ?>"
                     onclick="bookSeat(<?= $seat['id'] ?>, '<?= $seat['status'] ?>')">
                    Seat <?= $seat['id'] ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Booking Form -->
        <div class="booking-form" id="booking-form">
            <h2>Book Your Seat</h2>
            <form id="bookingForm">
                <input type="text" id="name" name="name" placeholder="Enter your name" required><br><br>
                <input type="email" id="email" name="email" placeholder="Enter your email" required><br><br>
                <input type="hidden" id="seat_id" name="seat_id">
                <input type="hidden" id="status" name="status">
                <button type="submit">Book Seat</button>
            </form>
            <button onclick="closeForm()">Cancel</button>
        </div>

        <!-- Seat Info Popup -->
        <div class="overlay" id="overlay"></div>
        <div class="seat-info" id="seat-info">
            <h3>Seat Information</h3>
            <p id="seat-status"></p>
            <button onclick="closeSeatInfo()">Close</button>
        </div>

    </div>

    <script>
        // JavaScript for handling seat click and booking form
        const seats = document.querySelectorAll('.seat');
        const overlay = document.getElementById('overlay');
        const seatInfo = document.getElementById('seat-info');
        const seatStatus = document.getElementById('seat-status');
        const bookingForm = document.getElementById('booking-form');

        function bookSeat(seatId, status) {
            if (status === 'occupied') {
                alert('This seat is already occupied.');
                return;
            }

            document.getElementById('seat_id').value = seatId;
            document.getElementById('status').value = 'booked';
            bookingForm.style.display = 'block';
        }

        function closeForm() {
            bookingForm.style.display = 'none';
        }

        function closeSeatInfo() {
            overlay.style.display = 'none';
            seatInfo.style.display = 'none';
        }

        // Show seat information in the popup
        seats.forEach(seat => {
            seat.addEventListener('click', function() {
                const seatId = seat.getAttribute('data-seat-id');
                const status = seat.getAttribute('data-status');
                
                seatStatus.innerText = `Seat ID: ${seatId}\nStatus: ${status}`;
                
                overlay.style.display = 'block';
                seatInfo.style.display = 'block';
            });
        });
    </script>
</body>
</html>
