<?php 
require_once "../classes.php";

$purok = new Purok();

if($_GET['id']) {
	$id = $_GET['id'];
	$purok->delete($id);
	header('location: /btcms/barangay-captain/purok.php?delete=true');
	exit;
}
?>