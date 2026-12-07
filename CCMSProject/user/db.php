<?php
$host     = "sql204.infinityfree.com";
$username = "if0_42340101";
$password = "Rajan232430";
$database = "if0_42340101_ccms_freshdb";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>