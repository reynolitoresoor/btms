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

if($_GET) {
    $data['from'] = isset($_GET['from']) ? $_GET['from'] : '';
    $data['to'] = isset($_GET['to']) ? $_GET['to'] : '';
    $complaints = $complaint->getAllComplaintsByDate($data);
} else {
    $complaints = $complaint->getAllComplaints();
    
}

$date=date_create(date('Y-m-d'));
date_sub($date,date_interval_create_from_date_string("15 days"));


$page_title = "Complaint Report Lists";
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
            <h1 class="fw-bold">Complaint Report Lists</h1>
            <div class="row mb-3">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-4 d-flex flex-row align-items-center gap-2">
                            <label class="form-label">From Date</label>
                            <div class="form-group">
                                <input type="date" name="from" value="<?php echo isset($_GET['from'])?$_GET['from']:date_format($date,'Y-m-d'); ?>" class="form-control" style="width: 100%;">
                            </div>
                        </div>
                        <div class="col-md-5 d-flex flex-row align-items-center gap-2">
                            <label class="form-label">To Date</label>
                            <div class="form-group">
                                <input type="date" name="to" value="<?php echo isset($_GET['to'])?$_GET['to']:date('Y-m-d'); ?>" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
            <table class="table" id="datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>File</th>
                        <th>Complaint</th>
                        <th>Description</th>
                        <th>Complaint Type</th>
                        <th>Complaint Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($complaints): foreach($complaints as $c): ?>
                    <tr>
                        <td><?php echo $c['complaint_id']; ?></td>
                        <td><img class="img-responsive" width="100px" src="<?php echo $c['file_upload']; ?>" /></td>
                        <td><?php echo $c['complaint']; ?></td>
                        <td><?php echo $c['complaint_description']; ?></td>
                        <td><?php echo $c['type']; ?></td>
                        <td><?php 
                            $date = date_create($c['created_at']);
                            $complaint_date = date_format($date, 'F, d Y h:ia');
                            echo '<span>'.$complaint_date.'</span>';
                        ?></td>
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
                      <select class="form-control" name="status" required>
                          <option value="" selected disabled>Select Status</option>
                          <option value="1">Accept</option>
                          <option value="2">Cancel</option>
                      </select>
                      <input type="hidden" value="" name="id" id="complaint_id" />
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
$(document).ready(function(){
    $('#datatable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 2, 3 ]
                }
            }
        ]
    } );
})

function updateStatus(e) {
   $('#editStatusModal').modal('show');
   var id = $(e.target).data('id');
   $('#editStatusModal').find('#complaint_id').val(id);
}
</script>
<?php include 'inc/footer.php'; ?>
