<?php
include_once("header.php");
?>

<h1>Admin Employee Management Page</h1>

<!-- Style Section -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f7fc;
        color: #333;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        color: #3498db;
        margin-top: 20px;
        font-size: 36px;
        font-weight: bold;
    }

    .employee-list {
        margin: 30px auto;
        width: 80%;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .employee-list table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .employee-list th, .employee-list td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    .employee-list tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .employee-list tr:hover {
        background-color: #f1f1f1;
        transform: scale(1.02);
        transition: all 0.3s;
    }

    .employee-list th {
        background-color: #3498db;
        color: white;
    }

    .employee-list td {
        font-size: 16px;
    }

    .employee-list a {
        color: #3498db;
        text-decoration: none;
        transition: color 0.3s;
    }

    .employee-list a:hover {
        color: #e74c3c;
    }
</style>

<!-- Employee Table -->
<div class="employee-list">
    <h2>Employee Records</h2>

    <?php
    $cnn = mysqli_connect("localhost", "root", "", "cyberacafe");
    $qry = "SELECT * FROM employees";
    $result = $cnn->query($qry);

    if ($result->num_rows > 0) {
        echo "<table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>";

        // Display employee details in rows
        while ($row = $result->fetch_assoc()) {
            $Employees_Id = $row["Employees_Id"];
            $Email = $row["Email"];
            $Phone_Number = $row["Phone_Number"];
            $Role = $row["Role"];

            echo "<tr>
                    <td>$Employees_Id</td>
                    <td>$Email</td>
                    <td>$Phone_Number</td>
                    <td>$Role</td>
                </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<p>No records found.</p>";
    }
    ?>

</div>

<?php
include_once("footer.php");
?>