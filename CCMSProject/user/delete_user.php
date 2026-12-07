<?php
session_start();
require_once 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    $_SESSION['error'] = "You must be logged in to perform this action.";
    header('Location: employeeslogin.php');
    exit;
}

// Check if ID parameter exists and is valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Invalid user ID.";
    header('Location: admin_index.php');
    exit;
}

$user_id = $_GET['id'];

try {
    // Prepare delete statement
    $stmt = $conn->prepare("DELETE FROM users WHERE User_Id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    // Check if any row was affected
    if ($stmt->affected_rows > 0) {
        $_SESSION['success'] = "User deleted successfully!";
    } else {
        $_SESSION['error'] = "User not found or already deleted.";
    }
    
    $stmt->close();
} catch (Exception $e) {
    $_SESSION['error'] = "Error deleting user: " . $e->getMessage();
}

$conn->close();
header('Location: admin_index.php');
exit;
?>