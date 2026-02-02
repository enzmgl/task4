<?php 
session_start();

require 'connection.php';
$connect = Connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

try {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($username === '' || $password === '' || $confirm_password === '') {
        throw new Exception("All fields are required.");
    }

    if (strlen($username) < 3) {
        throw new Exception("Username must be at least 3 characters long.");
    }

    if (strlen($password) < 6) {
        throw new Exception("Password must be at least 6 characters long.");
    }

    if ($password !== $confirm_password) {
        throw new Exception("Passwords do not match.");
    }


    $stmt = $connect->prepare("SELECT id FROM tbl_users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        throw new Exception("Username already exists. Please choose another.");
    }


    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $sql = "INSERT INTO tbl_users (username, password) VALUES (?, ?)";
    $stmt = $connect->prepare($sql);
    $stmt->execute([$username, $hashed_password]);

    $_SESSION['success'] = "Account created successfully! Please login.";
    header("Location: register.php");
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header("Location: register.php");
    exit;
}
?>