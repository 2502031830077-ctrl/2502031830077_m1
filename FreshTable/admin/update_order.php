<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once 'auth.php';

$order_id = (int) ($_POST['order_id'] ?? 0);
$status = $_POST['status'] ?? 'pending';

if ($order_id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'si', $status, $order_id);
    mysqli_stmt_execute($stmt);
}

redirect('orders.php');