<?php
require_once '../include/db.php';
require_once '../Authority/function.php';

// Check if user is authenticated
if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    // set a flash message and redirect to login
    $_SESSION['error'] = 'Please log in to access this page.';
    header('Location: ../login.php');
    exit();
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // set a flash message and redirect to home
    $_SESSION['error'] = 'You do not have permission to access this page.';
    header('Location: ../index.php');
    exit();
}

// User is authenticated and is admin - continue with page
