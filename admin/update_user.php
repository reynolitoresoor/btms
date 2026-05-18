<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["userId"]) && isset($_POST["newUsername"]) && isset($_POST["newPassword"]) && isset($_POST["newUserType"])) {
    $userIdToUpdate = $_POST["userId"];
    $newUsername = $_POST["newUsername"];
    $newPassword = $_POST["newPassword"];
    $newUserType = $_POST["newUserType"];

    // Call the updateUser function from your existing code
    if (updateUser($userIdToUpdate, $newUsername, $newPassword, $newUserType)) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
