<?php 
require_once('../classes.php');

if($_POST) {
	$user_id = $_POST['user_id'];
	$user = new User();
	$result = $user->getUserById($user_id);
    
    echo json_encode($result);
}
?>