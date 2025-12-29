<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM User WHERE Email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Verify user exists and password is correct
    if ($user && password_verify($pass, $user['Password'])) {
        
        // Store user info in Session
        $_SESSION['user_id'] = $user['User_ID'];
        $_SESSION['name']    = $user['Name'];
        $_SESSION['role']    = $user['Role'];

        // Redirect based on role
        if ($user['Role'] === 'Owner') {
            header("Location: ../views/owner/dashboard.php");
        } else {
            header("Location: ../views/renter/dashboard.php");
        }
        exit();
    } else {
        echo "Invalid username or password. <a href='../login.php'>Try again</a>";
    }
}