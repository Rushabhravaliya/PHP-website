<?php
// register_process.php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Check if passwords match and fields aren't empty
    if (!empty($fullname) && !empty($email) && !empty($password)) {
        if ($password !== $confirm_password) {
            header("Location: register.php?error=" . urlencode("Passwords do not match"));
            exit();
        }

        if ($pdo) {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                header("Location: register.php?error=" . urlencode("Email already in use"));
                exit();
            }

            // Insert new user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$fullname, $email, $hash]);
            $user_id = $pdo->lastInsertId();

            // Set session data
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = htmlspecialchars($fullname);
            
            header("Location: profile.php");
            exit();
        } else {
            header("Location: register.php?error=" . urlencode("Database connection error"));
            exit();
        }

    } else {
        header("Location: register.php?error=" . urlencode("Please fill in all fields"));
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>
