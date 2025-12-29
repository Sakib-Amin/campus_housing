<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_SESSION['user_id'];
    
    // Captured from form
    $budget    = $_POST['budget'];
    $lifestyle = $_POST['lifestyle'];
    $uni       = $_POST['uni_name'];
    $city      = $_POST['city'];
    
    // New Matchmaking attributes
    $smoker          = $_POST['smoker'];
    $sleep_habit     = $_POST['sleep_habit'];
    $cleanliness     = $_POST['cleanliness'];
    $noise_tolerance = $_POST['noise_tolerance'];
    $study_location  = $_POST['study_location'];

    try {
        $pdo->beginTransaction();

        // 1. Update Renter table (Budget & Lifestyle)
        $stmt1 = $pdo->prepare("UPDATE Renter SET Budget = ?, Lifestyle = ? WHERE Renter_ID = ?");
        $stmt1->execute([$budget, $lifestyle, $uid]);

        // 2. Update User table (The new Matchmaking columns)
        // Note: Address or Phone updates can be added here too if they are in your form
        $stmtUser = $pdo->prepare("UPDATE User SET 
            smoker = ?, 
            sleep_habit = ?, 
            cleanliness = ?, 
            noise_tolerance = ?, 
            study_location = ? 
            WHERE User_ID = ?");
        $stmtUser->execute([$smoker, $sleep_habit, $cleanliness, $noise_tolerance, $study_location, $uid]);

        // 3. Insert or Update University table
        $stmt2 = $pdo->prepare("INSERT INTO University (Renter_ID, Uni_Name) VALUES (?, ?) 
                                ON DUPLICATE KEY UPDATE Uni_Name = VALUES(Uni_Name)");
        $stmt2->execute([$uid, $uni]);

        // 4. Insert or Update Region table
        $stmt3 = $pdo->prepare("INSERT INTO Region (Renter_ID, City) VALUES (?, ?) 
                                ON DUPLICATE KEY UPDATE City = VALUES(City)");
        $stmt3->execute([$uid, $city]);

        $pdo->commit();
        header("Location: ../views/renter/profile.php?status=success");

    } catch (Exception $e) {
        $pdo->rollBack();
        // It's better to redirect with an error message than to 'echo'
        header("Location: ../views/renter/profile.php?status=error&msg=" . urlencode($e->getMessage()));
    }
}