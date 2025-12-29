<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    try {
        $pdo->beginTransaction();

        // 1. Insert into the Master 'User' table
        // We don't mention User_ID because it's AUTO_INCREMENT
        $stmt = $pdo->prepare("INSERT INTO `User` (Name, Email, Password, Role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $role]);

        // 2. IMPORTANT: Catch the ID that was just generated for this user
        $new_id = $pdo->lastInsertId();

        // 3. Insert into the Sub-table based on the role
        if ($role === 'Owner') {
            $stmtRole = $pdo->prepare("INSERT INTO Owner (Owner_ID) VALUES (?)");
        } else {
            $stmtRole = $pdo->prepare("INSERT INTO Renter (Renter_ID) VALUES (?)");
        }
        $stmtRole->execute([$new_id]);

        $pdo->commit();

        echo "<script>alert('Account created! Your unique ID is: $new_id'); window.location.href='../login.php';</script>";

    } catch (PDOException $e) {
        $pdo->rollBack();
        if ($e->getCode() == 23000) {
            echo "Error: This email address is already in use.";
        } else {
            echo "Registration Failed: " . $e->getMessage();
        }
    }
}