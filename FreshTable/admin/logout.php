<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Clear the session
session_unset();
session_destroy();

redirect('../login.php');