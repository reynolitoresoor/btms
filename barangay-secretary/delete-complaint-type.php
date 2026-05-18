<?php 
require_once "../classes.php";

$complaint_type = new ComplaintType();

if($_GET['id']) {
	$id = $_GET['id'];
	$complaint_type->delete($id);
	header('location: /btcms/barangay-secretary/complaint-type.php?delete=true');
	exit;
}
?>