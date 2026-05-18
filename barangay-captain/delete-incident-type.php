<?php 
require_once "../classes.php";

$incident_type = new IncidentType();

if($_GET['id']) {
	$id = $_GET['id'];
	$incident_type->delete($id);
	header('location: /btcms/barangay-captain/incident-type.php?delete=true');
	exit;
}
?>