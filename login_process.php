<?php 
session_start();

require 'connection.php';
$connect = Connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

try {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        throw new Exception("Username and password are required.");
    }


    $sql = "SELECT id, username, password FROM tbl_users WHERE username = ?";
    $stmt = $connect->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user->password)) {
        throw new Exception("Invalid username or password.");
    }

    $_SESSION['user_id'] = $user->id;
    $_SESSION['username'] = $user->username;
    $_SESSION['toast'] = [
        'type' => 'success',
        'title' => 'Welcome',
        'body' => 'Login successful!'
    ];

    header("Location: employee.php");
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header("Location: login.php");
    exit;
}
?>