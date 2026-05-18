<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["userId"])) {
    $userIdToDelete = $_POST["userId"];

    // Call the deleteUser function from your existing code
    if (deleteUser($userIdToDelete)) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>