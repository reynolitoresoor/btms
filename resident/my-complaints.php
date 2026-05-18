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
    $complaints = $complaint->getComplaintsByStatus($userdata['user_id'], $status);
} else {
    $complaints = $complaint->getComplaints($userdata['user_id']);
}

if($_POST) {
    $data = $_POST;
    $result = $complaint->updateMyComplaint($data, $userdata['user_id']);
    if(!$result->errors) {
        header('location: ?update=success');
        exit;
    }
}


$page_title = "My Complaints";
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
                <p class="text-success">Complaint successfully deleted! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($_GET['update'])): ?>
            <div class="my-3">
                <p class="text-success">Complaint successfully updated! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($result->errors)): ?>
            <div class="my-3">
                <?php foreach($result->errors as $error): ?>
                <p class="text-danger"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">My Complaints</h1>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>File</th>
                        <th>Complaint</th>
                        <th>Description</th>
                        <th>Complaint Type</th>
                        <th>Witness</th>
                        <th>Complaint Date</th>
                        <th>Date Approved</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($complaints as $c): ?>
                    <tr>
                        <td><?php echo $c['complaint_id']; ?></td>
                        <td><img class="img-responsive" width="100px" src="<?php echo $c['file_upload']; ?>" /></td>
                        <td><?php echo $c['complaint']; ?></td>
                        <td><?php echo $c['complaint_description']; ?></td>
                        <td><?php echo $c['type']; ?></td>
                        <td><?php echo $c['witness']; ?></td>
                        <td><?php 
                            $date = date_create($c['created_at']);
                            $date_updated = date_format($date, 'F, d Y h:ia');
                            echo '<span class="">'.$date_updated.'</span>';
                        ?></td>
                        <td><?php 
                            $date = date_create($c['updated_at']);
                            $date_updated = date_format($date, 'F, d Y h:ia');
                            if($c['status'] == 1) {
                                echo '<span class="text-success">'.$date_updated.'</span>';
                            }
                        ?></td>
                        <td><?php if($c['status'] == 0){echo '<span class="text-danger">Pending</span>';}else if($c['status'] == 2) {echo '<span class="text-secondary">Cancelled</span>';}else{echo '<span class="text-success">Accepted</span>';} ?></td>
                        <td>
                            <a onclick="editComplaint(event)" data-id="<?php echo $c['complaint_id']; ?>" class="text-primary"><i class="bi bi-pencil"></i>Edit</a>
                            <!-- <a onclick="return confirm('Are you sure you want to delete this complaint?')" href="/btcms/resident/delete-complaint.php?id=<?php //echo $c['complaint_id']; ?>" class="text-danger" title="Delete Complaint"><i class="bi bi-trash"></i>Delete</a> -->
                        </td>
                    </tr>
                    <?php endforeach; ?>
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
              <h5 class="modal-title text-light">Edit Complaint</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                    <div class="col-12">
                        <div class="form-group my-3">
                            <label class="form-label">Complaint <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="complaint" name="complaint" placeholder="Your complaint" required="">
                        </div> 
                        <div class="form-group" id="complaint_file">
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
                            <label class="form-label">Complaint Type <span class="text-danger">*</span></label>
                            <select class="form-control" id="complaint_type" name="complaint_type">
                                <option value="" disabled="" selected="">Select Complaint Type</option>
                                <?php foreach($complaint_types as $c): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo $c['type']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea rows="8" id="description" name="description" class="form-control" placeholder="Description here..."></textarea>
                        </div> 
                        <input type="hidden" id="complaint_id" name="complaint_id" value="" />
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
function editComplaint(e) {
   $('#editComplaintModal').modal('show');
   var id = $(e.target).data('id');
   
   $.ajax({
      url: "/btcms/requests/get-complaint.php",
      method: 'POST',
      data: {
        complaint_id: id
      },
      success: function(response){
        var obj = JSON.parse(response);
        console.log(response);
        $('#editComplaintModal').find('#complaint_id').val(obj.complaint_id);
        $('#editComplaintModal').find('#complaint').val(obj.complaint);
        $('#editComplaintModal').find('#purok').val(obj.purok_id);
        $('#editComplaintModal').find('#complaint_type').val(obj.complaint_type_id);
        $('#editComplaintModal').find('#description').val(obj.description);
        $('#editComplaintModal').find('#complaint_file').show().find('img').attr('src', obj.file_upload);
      }
    });
}
</script>

<?php include 'inc/footer.php'; ?>
