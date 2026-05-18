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

$puroks = $purok->getAllPuroks();
$complaint_types = $complaint_type->getAllComplaintType();
$complaints = $complaint->getComplaints($userdata['user_id']);

if($_POST) {
    $data = $_POST;
    $result = $complaint->fileComplaint($data, $userdata['user_id']);
    if($result) {
        header('location: ?save=success');
        exit;
    }
}


$page_title = "My Complaints";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['delete'])): ?>
            <div class="my-3">
                <p class="text-success">Complaint successfully delete! </p>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">My Complaints</h1>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Complaint</th>
                        <th>Description</th>
                        <th>Complaint Type</th>
                        <th>Witness</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($complaints as $c): ?>
                    <tr>
                        <td><?php echo $c['complaint_id']; ?></td>
                        <td><?php echo $c['complaint']; ?></td>
                        <td><?php echo $c['complaint_description']; ?></td>
                        <td><?php echo $c['type']; ?></td>
                        <td><?php echo $c['witness']; ?></td>
                        <td><?php if($c['status'] == 0){echo '<span class="text-danger">Pending</span>';}else{echo '<span class="text-success">Accepted</span>';} ?></td>
                        <td>
                            <a href="#" class="text-primary"><i class="bi bi-pencil"></i></a>
                            <a onclick="return confirm('Are you sure you want to delete this complaint?')" href="/btcms/resident/delete-complaint.php?id=<?php echo $c['complaint_id']; ?>" class="text-danger" title="Delete Complaint"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'inc/footer.php'; ?>