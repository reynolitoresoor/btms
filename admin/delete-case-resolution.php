<?php 
require_once "../classes.php";

$case_resolution = new CaseResolutions();

if($_GET['id']) {
	$id = $_GET['id'];
	$case_resolution->delete($id);
	header('location: /btcms/barangay-captain/case-resolutions.php?delete=true');
	exit;
}
?>