<?php 
require_once "../classes.php";

$incident = new Incident();

if($_GET['id']) {
	$id = $_GET['id'];
	$incident->delete($id);
	header('location: /btcms/admin/incident-reports.php?delete=true');
	exit;
}
?>