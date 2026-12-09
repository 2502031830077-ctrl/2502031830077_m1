<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Check if admin is logged in
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    redirect('../login.php');
}
?>