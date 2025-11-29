<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$localhost = 'localhost';
$username = 'root';
$password = '';
$dbname = 'sabzimandi_db';

$conn = mysqli_connect($localhost, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to redirect with message
function redirect($location, $message = null)
{
    if (!headers_sent()) {
        if ($message !== null) {
            $_SESSION['flash_message'] = $message;
        }
        header('Location: ' . $location);
        exit();
    } else {
        ob_start();
        if ($message !== null) {
            $_SESSION['flash_message'] = $message;
        }
        header('Location: ' . $location);
        exit();
        ob_end_flush();
    }
}
// img (for product images)
