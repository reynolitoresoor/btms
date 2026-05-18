<?php 
require_once('../classes.php');

if($_POST) {
	$id = $_POST['id'];
	$case_report = new CaseReport();
	$result = $case_report->getCaseReport($id);
    
     echo json_encode($result);
}
?>