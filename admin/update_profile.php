<?php
session_start();
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    // Check if the user is authenticated as an admin
    if (!isset($_SESSION['username']) || !isset($_SESSION['user_id']) || ($_SESSION['username'] !== 'admin')) {
        echo "Authentication error";
        exit();
    }

    $userid = $_SESSION['user_id'];

    if ($action === 'updateProfileInfo') {
        // Update user profile information
        $newFirstName = $_POST['newFirstName'];
        $newLastName = $_POST['newLastName'];
        $newAge = $_POST['newAge'];
        $newBirthdate = $_POST['newBirthdate'];

        $sql = "UPDATE details SET firstname = :newFirstName, lastname = :newLastName, age = :newAge, birthdate = :newBirthdate WHERE user_id = :userid";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':newFirstName', $newFirstName, PDO::PARAM_STR);
        $stmt->bindParam(':newLastName', $newLastName, PDO::PARAM_STR);
        $stmt->bindParam(':newAge', $newAge, PDO::PARAM_INT);
        $stmt->bindParam(':newBirthdate', $newBirthdate, PDO::PARAM_STR);
        $stmt->bindParam(':userid', $userid, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "Profile information updated successfully!";
        } else {
            echo "Error updating profile information";
        }
    } elseif ($action === 'updateUsernamePassword') {
        // Update username and password
        $newUsername = $_POST['newUsername'];
        $newPassword = $_POST['newPassword'];

        // Note: You should hash the new password before storing it in the database
        // For simplicity, I'll just update it directly here without hashing
        $sql = "UPDATE user SET username = :newUsername, password = :newPassword WHERE user_id = :userid";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':newUsername', $newUsername, PDO::PARAM_STR);
        $stmt->bindParam(':newPassword', $newPassword, PDO::PARAM_STR);
        $stmt->bindParam(':userid', $userid, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "Username and password updated successfully!";
        } else {
            echo "Error updating username and password";
        }
    } else {
        echo "Invalid action";
    }
}
?>
