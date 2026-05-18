<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$purok = new Purok();
$complaint_type = new ComplaintType();
$complaint = new Complaint();
$message = new Message();

$puroks = $purok->getAllPuroks();
$complaint_types = $complaint_type->getAllComplaintType();
$complaints = $complaint->getComplaints($userdata['user_id']);
$messages = $message->getAllMessages();

if($_POST) {
    $data = $_POST;
    $result = $complaint->fileComplaint($data, $userdata['user_id']);
    if($result) {
        header('location: ?save=success');
        exit;
    }
}


$page_title = "Messages";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['delete'])): ?>
            <div class="my-3">
                <p class="text-success">Message successfully delete! </p>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Messages</h1>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Profile</th>
                        <th>Name</th>
                        <th>Message</th>
                        <th>Reply Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($messages): foreach($messages as $m): ?>
                    <tr>
                        <td><?php echo $m['message_id']; ?></td>
                        <td><img class="img-responsive" width="100px" src="<?php echo isset($m['profile']) ? $m['profile'] : '../images/profile.png'; ?>" /></td>
                        <td><?php echo $m['last_name'].', '.$m['first_name'].' '.$m['middle_name']; ?></td>
                        <td><?php echo $m['message']; ?></td>
                        <td>
                            <a href="reply.php?id=<?php echo $m['message_id']; ?>" class="text-primary"><i class="bi bi-envelope"></i>Reply</a>                        </td>
                    </tr>
                    <?php endforeach; else: ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'inc/footer.php'; ?>