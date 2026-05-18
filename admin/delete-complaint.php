<?php 
require_once "../classes.php";

$complaint = new Complaint();

if($_GET['id']) {
	$id = $_GET['id'];
	$complaint->delete($id);
	header('location: /btcms/admin/my-complaints.php?delete=true');
	exit;
}
?>