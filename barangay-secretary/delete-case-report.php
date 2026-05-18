<?php 
require_once "../classes.php";

$case_report = new CaseReport();

if($_GET['id']) {
	$id = $_GET['id'];
	$case_report->delete($id);
	header('location: /btcms/barangay-captain/case-reports.php?delete=true');
	exit;
}
?>