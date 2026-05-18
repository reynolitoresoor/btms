<?php 
require_once('../classes.php');

if($_POST) {
	$id = $_POST['complaint_id'];
	$complaint = new Complaint();
	$result = $complaint->getComplaintById($id);
    
    echo json_encode($result->fetch_assoc());
}
?>