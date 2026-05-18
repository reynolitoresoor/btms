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
    $incidents = $incident->getIncidentsByStatus($userdata['user_id'], $status);
} else {
    $incidents = $incident->getIncidents($userdata['user_id']);
}

if($_POST) {
    $data = $_POST;
    $result = $incident->add($data, $userdata['user_id']);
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
            <h1 class="fw-bold">My Incident Reports</h1>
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
                        <td><?php $date = date_create($c['date_created']); echo date_format($date, 'F d, Y h:ia'); ?></td>
                        <td><?php if($c['status'] == 0){echo '<span class="text-danger">Pending</span>';}else if($c['status'] == 2) {echo '<span class="text-secondary">Cancelled</span>';}else{echo '<span class="text-success">Accepted</span>';} ?></td>
                        <td>
                            <a onclick="editIncident(event)" data-id="<?php echo $c['incident_id']; ?>" data-incident_date="<?php $date = date_create($c['incident_date']); echo date_format($date, 'm/d/Y h:iA'); ?>" class="text-primary"><i class="bi bi-pencil"></i>Edit</a>
                            <!-- <a onclick="return confirm('Are you sure you want to delete this complaint?')" href="/btcms/resident/delete-complaint.php?id=<?php //echo $c['complaint_id']; ?>" class="text-danger" title="Delete Complaint"><i class="bi bi-trash"></i>Delete</a> -->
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
<div class="modal fade" id="editComplaintModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="" enctype="multipart/form-data">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Edit Incident</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                    <div class="col-12">
                        <div class="form-group my-3">
                            <label class="form-label">Incident <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="incident" name="incident" placeholder="Incident report" required="">
                        </div> 
                        <div class="form-group" id="incident_file">
                            <img src="" class="img-responsive" width="150px" />
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Upload File </label>
                            <input type="file" class="form-control" id="file" name="file" placeholder="Your complaint">
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Purok <span class="text-danger">*</span></label>
                            <select class="form-control" id="purok" name="purok">
                                <option value="" disabled="" selected="">Select Purok</option>
                                <?php foreach($puroks as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo $p['purok']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Incident Type <span class="text-danger">*</span></label>
                            <select class="form-control" id="incident_type" name="incident_type" id="incident_type">
                                <option value="" disabled="" selected="">Select Incident Type</option>
                                <?php foreach($incident_types as $c): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo $c['type']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea rows="8" id="description" name="description" class="form-control" placeholder="Description here..."></textarea>
                        </div> 
                        <div class="form-group">
                            <label class="form-label">Incident Date <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="incident_date" value="" id="incident_date" class="form-control" required>
                        </div> 
                        <input type="hidden" id="id" name="id" value="" />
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
function editIncident(e) {
   $('#editComplaintModal').modal('show');
   var id = $(e.target).data('id');
   var incident_date = $(e.target).data('incident_date');
   var incident_time = $(e.target).data('incident_time');
   
   $.ajax({
      url: "/btcms/requests/get-incident.php",
      method: 'POST',
      data: {
        id: id
      },
      success: function(response){
        var obj = JSON.parse(response);
        $('#editComplaintModal').find('#id').val(obj.id);
        $('#editComplaintModal').find('#incident').val(obj.incident);
        $('#editComplaintModal').find('#purok').val(obj.purok_id);
        $('#editComplaintModal').find('#incident_type').val(obj.incident_type_id);
        $('#editComplaintModal').find('#description').val(obj.description);
        $('#editComplaintModal').find('#incident_file').show().find('img').attr('src', obj.file_upload);
        $('#editComplaintModal').find('#incident_date').val(obj.incident_date);
        $('#editComplaintModal').find('#incident_time').val(obj.incident_time);
      }
    });
}
</script>

<?php include 'inc/footer.php'; ?>
