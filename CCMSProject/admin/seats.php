<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "cybercafe";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$seats = [];
$sql = "SELECT * FROM seats";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $seats[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chair Style Seats</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #101020;
            color: white;
            display: flex;
        }

        nav {
            width: 220px;
            background-color: #1b1b2f;
            padding-top: 30px;
            position: fixed;
            height: 100%;
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }

        nav ul li {
            padding: 15px 20px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        .main-content {
            margin-left: 220px;
            padding: 40px;
            flex: 1;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .seat-layout {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 25px;
        }

        .seat {
            width: 120px;
            height: 160px;
            position: relative;
            background: linear-gradient(to bottom, #2e2e4d, #1c1c33);
            border-radius: 20px 20px 10px 10px;
            box-shadow: 0 0 20px rgba(0,255,255,0.1);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .seat::before {
            content: "";
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 20px;
            background: #2e2e4d;
            border-radius: 10px 10px 0 0;
            box-shadow: inset 0 0 5px rgba(255,255,255,0.05);
        }

        .seat::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 20%;
            width: 60%;
            height: 10px;
            background: #1c1c33;
            border-radius: 5px;
        }

        .seat .cushion {
            width: 80%;
            height: 60%;
            margin: 40% auto 0;
            background: radial-gradient(circle at top left, #3c3c6b, #1c1c33);
            border-radius: 10px;
            box-shadow: inset 0 0 5px rgba(255,255,255,0.1);
        }

        .seat.available {
            background: linear-gradient(to bottom, #28a745, #19692c);
            box-shadow: 0 0 15px #28a745aa;
        }

        .seat.occupied {
            background: linear-gradient(to bottom, #c62828, #8e0000);
            box-shadow: 0 0 15px #c62828aa;
        }

        .seat.selected {
            background: linear-gradient(to bottom, #1565c0, #003c8f);
            box-shadow: 0 0 20px #42a5f5aa;
            transform: scale(1.05);
        }

        .seat:hover {
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 0 25px #00fff7;
        }

        .seat-info {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #1c1c2e;
            padding: 25px;
            border-radius: 10px;
            z-index: 10;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            text-align: center;
        }

        .seat-info h3 {
            margin-top: 0;
        }

        .seat-info button {
            margin-top: 15px;
            background: #28a745;
            border: none;
            padding: 10px 20px;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .seat-info button:hover {
            background: #23983c;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            background: rgba(0,0,0,0.5);
            width: 100%;
            height: 100%;
            display: none;
            z-index: 5;
        }
    </style>
</head>
<body>

<nav>
    <ul>
        <h2 style="text-align:center;">Cyber Cafe</h2>
        <li><a href="#">Home</a></li>
        <li><a href="#">Dashboard</a></li>
        <li><a href="#">Users</a></li>
        <li><a href="#">Reports</a></li>
        <li><a href="#">Settings</a></li>
        <li><a href="#">Logout</a></li>
    </ul>
</nav>

<div class="main-content">
    <h1>Chair Styled Seat Layout</h1>
    <div class="seat-layout">
        <?php 
        if (!empty($seats)) {
            foreach ($seats as $seat): ?>
                <div class="seat <?= $seat['status'] ?>" data-seat-id="<?= $seat['id'] ?>" data-status="<?= $seat['status'] ?>">
                    <div class="cushion">Seat <?= $seat['id'] ?></div>
                </div>
            <?php endforeach;
        } else {
            echo "<p>No seats found.</p>";
        }
        ?>
    </div>
</div>

<div class="overlay" id="overlay"></div>
<div class="seat-info" id="seat-info">
    <h3>Seat Information</h3>
    <p id="seat-status"></p>
    <button onclick="closeSeatInfo()">Close</button>
</div>

<script>
    const seats = document.querySelectorAll('.seat');
    const overlay = document.getElementById('overlay');
    const seatInfo = document.getElementById('seat-info');
    const seatStatus = document.getElementById('seat-status');

    seats.forEach(seat => {
        seat.addEventListener('click', function () {
            const seatId = seat.getAttribute('data-seat-id');
            const status = seat.getAttribute('data-status');

            seatStatus.innerText = Seat ID: ${seatId}\nStatus: ${status};
            overlay.style.display = 'block';
            seatInfo.style.display = 'block';

            seats.forEach(s => s.classList.remove('selected'));
            seat.classList.add('selected');
        });
    });

    function closeSeatInfo() {
        overlay.style.display = 'none';
        seatInfo.style.display = 'none';
    }
</script>

</body>
</html>