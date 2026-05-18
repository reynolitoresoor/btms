<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$purok = new Purok();
$incident_type = new IncidentType();
$incident = new Incident();

$puroks = $purok->getAllPuroks();
$incident_types = $incident_type->getAllIncidentType();

if(isset($_GET['status'])) {
    $status = $_GET['status'];
    $incidents = $incident->getAllIncidentsByStatus($status);
} else {
    $incidents = $incident->getAllIncidents();
}

if($_POST) {
    $data = $_POST;
    $result = $incident->updateStatus($data, $userdata['user_id']);
    if(!$result->errors) {
        header('location: ?update=success');
        exit;
    }
}


$page_title = "My Incident Reports";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<style type="text/css">
    #complaint_file {
        display: none;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['delete'])): ?>
            <div class="my-3">
                <p class="text-success">Incident successfully deleted! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($_GET['update'])): ?>
            <div class="my-3">
                <p class="text-success">Incident successfully updated! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($result->errors)): ?>
            <div class="my-3">
                <?php foreach($result->errors as $error): ?>
                <p class="text-danger"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Incident Reports</h1>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>Case Number</th>
                        <th>File</th>
                        <th>Incident</th>
                        <th>Description</th>
                        <th>Incident Type</th>
                        <th>Remarks</th>
                        <th>Incident Date</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($incidents): foreach($incidents as $c): ?>
                    <tr>
                        <td><?php echo $c['case_number']; ?></td>
                        <td><img class="img-responsive" width="100px" src="<?php echo $c['file_upload']; ?>" /></td>
                        <td><?php echo $c['incident']; ?></td>
                        <td><?php echo $c['incident_description']; ?></td>
                        <td><?php echo $c['type']; ?></td>
                        <td><?php echo $c['remarks']; ?></td>
                        <td><?php if(isset($c['incident_date'])){$date = date_create($c['incident_date']); echo date_format($date, 'F d, Y h:ia');} ?></td>
                        <td><?php $date = date_create($c['created_at']); echo date_format($date, 'F d, Y h:ia'); ?></td>
                        <td><?php if($c['status'] == 0){echo '<span class="text-danger">Pending</span>';}else if($c['status'] == 2) {echo '<span class="text-secondary">Cancelled</span>';}else{echo '<span class="text-success">Accepted</span>';} ?></td>
                        <td>
                            <a onclick="updateStatus(event)" data-id="<?php echo $c['incident_id']; ?>" data-remarks="<?php echo $c['remarks']; ?>" data-status="<?php echo $c['status']; ?>" class="text-primary"><i class="bi bi-pencil"></i>Edit</a>
                            <a onclick="return confirm('Are you sure you want to delete this incident report?')" href="/btcms/barangay-captain/delete-incident.php?id=<?php echo $c['incident_id']; ?>" class="text-danger" title="Delete Complaint"><i class="bi bi-trash"></i>Delete</a>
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
                  </div>
                  <div class="form-group">
                      <label class="form-label">Remarks</label>
                      <textarea class="form-control" name="remarks" id="remarks"></textarea>
                      <input type="hidden" value="" name="id" id="id" />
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
   $('#editStatusModal').find('#id').val(id);
   if(status != 0) {
    $('#editStatusModal').find('#status').val(status);
   }
   $('#editStatusModal').find('#remarks').val(remarks);
}
</script>

<?php include 'inc/footer.php'; ?>
