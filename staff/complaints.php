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
if(isset($_GET['status'])) {
    $status = $_GET['status'];
    $complaints = $complaint->getAllComplaintsByStatus($status);
} else {
    $complaints = $complaint->getAllComplaints();
}

if($_POST) {
    $data = $_POST;
    $result = $complaint->updateStatus($data);

    if($result) {
        header('location: ?save=success');
        exit;
    }
}


$page_title = "Complaints";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Complaint successfully updated! </p>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Complaints</h1>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>File</th>
                        <th>Complaint</th>
                        <th>Description</th>
                        <th>Remarks</th>
                        <th>Witness</th>
                        <th>Complaint Type</th>
                        <th>Complaint Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($complaints): foreach($complaints as $c): ?>
                    <tr>
                        <td><?php echo $c['complaint_id']; ?></td>
                        <td><img class="img-responsive" width="100px" src="<?php echo $c['file_upload']; ?>" /></td>
                        <td><?php echo $c['complaint']; ?></td>
                        <td><?php echo $c['complaint_description']; ?></td>
                        <td><?php echo $c['remarks']; ?></td>
                        <td><?php echo $c['witness']; ?></td>
                        <td><?php echo $c['type']; ?></td>
                        <td><?php 
                            $date = date_create($c['created_at']);
                            $complaint_date = date_format($date, 'F, d Y h:ia');
                            echo '<span>'.$complaint_date.'</span>';
                        ?></td>
                        <td><?php if($c['status'] == 0){echo '<span class="text-danger">Pending</span>';}else if($c['status'] == 2) {echo '<span class="text-secondary">Cancelled</span>';}else{echo '<span class="text-success">Accepted</span>';} ?></td>
                        <td>
                            <a class="text-primary" data-id="<?php echo $c['complaint_id'] ?>" data-status="<?php echo $c['status'] ?>" data-remarks="<?php echo $c['remarks'] ?>" onclick="updateStatus(event)"><i class="bi bi-pencil"></i>Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No data available.</td>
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
                          <option value="1">Accept</option>
                          <option value="2">Cancel</option>
                      </select>
                      <input type="hidden" value="" name="id" id="complaint_id" />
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
function updateStatus(e) {
   $('#editStatusModal').modal('show');
   var id = $(e.target).data('id');
   var status = $(e.target).data('status');
   var remarks = $(e.target).data('remarks');
   $('#editStatusModal').find('#complaint_id').val(id);
   if(status != 0) {
    $('#editStatusModal').find('#status').val(status);
   }
   $('#editStatusModal').find('#remarks').val(remarks);
}
</script>
<?php include 'inc/footer.php'; ?>
