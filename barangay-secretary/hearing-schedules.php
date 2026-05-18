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
$hearing_schedule = new HearingSchedules();

$puroks = $purok->getAllPuroks();
$complaint_types = $complaint_type->getAllComplaintType();
if(isset($_GET['status'])) {
    $status = $_GET['status'];
    $complaints = $complaint->getAllComplaintsByStatus($status);
} else {
    $complaints = $complaint->getAllComplaints();
}

$hearing_schedules = $hearing_schedule->getAllHearingSchedules();

if($_POST) {
    $data = $_POST;
    $result = $hearing_schedule->updateStatus($data);

    if($result) {
        header('location: ?save=success');
        exit;
    }
}


$page_title = "Hearing Schedules";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Hearing successfully updated! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($_GET['hearing_save'])): ?>
            <div class="my-3">
                <p class="text-success">Hearing scheduled successfully! </p>
            </div>
            <?php endif; ?>
            <div class="d-flex flex-row justify-content-between align-items-center">
                <h1 class="fw-bold">Hearing Schedules</h1>
                <a class="btn btn-primary" href="create-hearing-schedule.php">Create Hearing Schedule</a>
            </div>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Profile</th>
                        <th>Name</th>
                        <th>Hearing</th>
                        <th>Description</th>
                        <th>Remarks</th>
                        <th>Schedule Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($hearing_schedules): foreach($hearing_schedules as $hs): ?>
                    <tr>
                        <td><?php echo $hs['id']; ?></td>
                        <td><?php echo isset($hs['profile']) ? '<img src="'.$hs['profile'].'" width="100px" class="img-responsive" />' : '<img class="img-responsive" src="../image/profile.png" width="50px" />'; ?></td>
                        <td><?php echo $hs['last_name'].', '.$hs['first_name'].' '.$hs['middle_name']; ?></td>
                        <td><?php echo $hs['name']; ?></td>
                        <td><?php echo $hs['description']; ?></td>
                        <td><?php echo $hs['remarks']; ?></td>
                        <td><?php $date = date_create($hs['schedule_date']); 
                                  echo date_format($date, 'F, d, Y h:sa');
                        ?></td>
                        <td><?php if($hs['status'] == 0){echo '<span class="text-danger">Pending</span>';}else if($hs['status'] == 2) {echo '<span class="text-secondary">Cancelled</span>';}else{echo '<span class="text-success">Done</span>';} ?></td>
                        <td>
                            <a class="text-primary" data-id="<?php echo $hs['id']; ?>" data-status="<?php echo $hs['status']; ?>" data-remarks="<?php echo $hs['remarks']; ?>" onclick="updateHearing(event)"><i class="bi bi-pencil"></i>Edit</a>
                            <a onclick="return confirm('Are you sure you want to delete this hearing?')" href="/btcms/barangay-councilor/delete-hearing-schedule.php?id=<?php echo $hs['id']; ?>" class="text-danger" title="Delete Hearing Schedule"><i class="bi bi-trash"></i>Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No data available.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit status modal -->
<div class="modal fade" id="editStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Edit Status</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                  <div class="form-group">
                      <label class="form-label">Status</label>
                      <select class="form-control" name="status" id="status" required>
                          <option value="" selected disabled>Select Status</option>
                          <option value="1">Done</option>
                          <option value="2">Cancel</option>
                      </select>
                      <input type="hidden" value="" name="id" id="id" />
                  </div>
                  <div class="form-group">
                      <label class="form-label">Remarks</label>
                      <textarea class="form-control" name="remarks" id="remarks"></textarea>
                  </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->
<script type="text/javascript">
function updateHearing(e) {
   $('#editStatusModal').modal('show');
   var id = $(e.target).data('id');
   var status = $(e.target).data('status');
   var remarks = $(e.target).data('remarks');
   $('#editStatusModal').find('#id').val(id);
   if(status != 0) {
    $('#editStatusModal').find('#status').val(status);
   } 
   $('#editStatusModal').find('#remarks').val(remarks);
}
</script>
<?php include 'inc/footer.php'; ?>
