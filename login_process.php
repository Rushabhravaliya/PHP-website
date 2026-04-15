<?php
// login_process.php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? 'profile.php';
    
    if (!empty($email) && !empty($password)) {
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT id, fullname, password_hash FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Set session data
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = htmlspecialchars($user['fullname']);
                
                header("Location: " . $redirect);
                exit();
            } else {
                header("Location: login.php?error=" . urlencode("Invalid email or password") . "&redirect=" . urlencode($redirect));
                exit();
            }
        } else {
            header("Location: login.php?error=" . urlencode("Database connection error") . "&redirect=" . urlencode($redirect));
            exit();
        }
    } else {
        header("Location: login.php?error=" . urlencode("Please enter both email and password") . "&redirect=" . urlencode($redirect));
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>
