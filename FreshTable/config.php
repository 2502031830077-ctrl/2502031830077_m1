<?php
/**
 * FreshTable — local database configuration
 * Change these values for your local development environment (XAMPP, WAMP, etc.)
 */

// For local development (XAMPP defaults)
// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASS', '');
// define('DB_NAME', 'freshtable');

// For production hosting (InfinityFree)
// Uncomment the lines below and comment out the local config above
// when deploying to your live hosting provider
define('DB_HOST', 'sql106.infinityfree.com');
define('DB_USER', 'if0_42565770');
define('DB_PASS', 'KZ4SQco2T9vhd');
define('DB_NAME', 'if0_42565770_freshtable');

require_once 'config_hosted.php';