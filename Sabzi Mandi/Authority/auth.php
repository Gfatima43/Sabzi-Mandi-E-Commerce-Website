<?php
session_start();
include '../include/db.php';

// Registration Handler
if (isset($_POST['register'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpass    = mysqli_real_escape_string($conn, $_POST['cpassword']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: ../register.php");
        exit();
    }

    // Password match check
    if ($password !== $cpass) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: ../register.php");
        exit();
    }

    // Check if user already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "Email already registered.";
        header("Location: ../register.php");
        exit();
    }

    // Hash password and insert
    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_pass', '$role')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Registration successful! You can now log in.";
        header("Location: ../login.php");
        exit();
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: ../register.php");
        exit();
    }
}

// Login Handler
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Validation
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and password are required.";
        header("Location: ../login.php");
        exit();
    }

    // Check user
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['auth'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['success'] = "Login successful! Welcome back.";

        // Redirect based on role
        if ($user['role'] == 'admin') {
            header("Location: ../Admin/index.php");
            exit();
        } else {
            header("Location: ../index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Invalid email or password.";
        header("Location: ../login.php");
        exit();
    }
}

// If no action specified, redirect to login
header("Location: ../login.php");
exit();
?>