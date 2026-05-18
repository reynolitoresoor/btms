<?php 
require_once "../classes.php";

$user = new User();

if($_GET['id']) {
	$id = $_GET['id'];
	$user->delete($id);
	header('location: /btcms/barangay-secretary/users.php?delete=true');
	exit;
}
?>