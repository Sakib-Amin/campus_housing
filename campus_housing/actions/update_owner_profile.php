<?php
session_start();
require_once '../config/db.php';

// Security check: Ensure user is logged in and is an Owner
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] === 'Owner') {
    $user_id = $_SESSION['user_id'];
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    try {
        if (!empty($password)) {
            // Hash new password if provided
            $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE User SET Name = ?, Email = ?, Phone = ?, Address = ?, Password = ? WHERE User_ID = ?";
            $params = [$name, $email, $contact, $hashed_pw, $user_id];
        } else {
            // Update other details only
            $sql = "UPDATE User SET Name = ?, Email = ?, Phone = ?, Address = ? WHERE User_ID = ?";
            $params = [$name, $email, $phone, $address, $user_id];
        }

        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            // Sync session name so navbar updates immediately
            $_SESSION['name'] = $name;
            
            // Redirect back with success message
            header("Location: ../views/owner/profile.php?status=success");
            exit();
        }
    } catch (PDOException $e) {
        die("Update failed: " . $e->getMessage());
    }
} else {
    // If someone tries to access this script directly or without being an owner
    header("Location: ../../login.php");
    exit();
}