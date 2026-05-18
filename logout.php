<?php 
session_start();
require_once "classes.php";

$user = new User();
$user_id = $_SESSION['user_data']['user_id'];
$user->updateOnlineStatus($user_id, 0);
if(session_destroy()) {
	header('location: login.php');
	exit;
}
?>