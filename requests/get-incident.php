<?php 
require_once('../classes.php');

if($_POST) {
	$id = $_POST['id'];
	$incident = new Incident();
	$result = $incident->getIncidentById($id);
    
    echo json_encode($result->fetch_assoc());
}
?>