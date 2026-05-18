<?php 
require_once('../classes.php');

if($_POST) {
	$id = $_POST['id'];
	$case_resolution = new CaseResolutions();
	$result = $case_resolution->getCaseResolution($id);
    
    echo json_encode($result);
}
?>