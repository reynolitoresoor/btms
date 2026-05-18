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

if(isset($_POST['add'])) {
    $data = $_POST;
    $result = $complaint_type->add($data);

    if($result) {
        header('location: ?save=success');
        exit;
    }
}

if(isset($_POST['edit'])) {
    $data = $_POST;
    $result = $complaint_type->edit($data);

    if($result) {
        header('location: ?edit=success');
        exit;
    }
}


$page_title = "Complaint Type";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Complaint type successfully created! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($_GET['edit'])): ?>
            <div class="my-3">
                <p class="text-success">Complaint Type successfully updated! </p>
            </div>
            <?php endif; ?>
            <div class="d-flex flex-row justify-content-between align-items-center">
                <h1 class="fw-bold">Complaint Type</h1>
                <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createComplaintTypeModal">Create Complaint Type</a>
            </div>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($complaint_types): foreach($complaint_types as $ct): ?>
                    <tr>
                        <td><?php echo $ct['id']; ?></td>
                        <td><?php echo $ct['type']; ?></td>
                        <td><?php echo $ct['description']; ?></td>
                        <td>
                            <a class="text-primary" data-id="<?php echo $ct['id'] ?>" data-type="<?php echo $ct['type'] ?>" data-description="<?php echo $ct['description'] ?>" onclick="editComplaintType(event)"><i class="bi bi-pencil"></i>Edit</a>
                            <a onclick="return confirm('Are you sure you want to delete this complaint type?')" href="/btcms/barangay-secretary/delete-complaint-type.php?id=<?php echo $ct['id']; ?>" class="text-danger" title="Delete Complaint Type"><i class="bi bi-trash"></i>Delete</a>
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
<div class="modal fade" id="createComplaintTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Create Complaint Type</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                  <div class="form-group">
                      <label class="form-label">Type</label>
                      <input type="text" name="type" class="form-control">
                  </div>
                  <div class="form-group">
                      <label class="form-label">Description</label>
                      <textarea rows="3" name="description" class="form-control" placeholder="Description here..."></textarea>
                  </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" name="add" class="btn btn-primary" value="add complaint type">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->
<!-- Edit status modal -->
<div class="modal fade" id="editComplaintTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Edit Complaint Type</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                  <div class="form-group">
                      <label class="form-label">Type</label>
                      <input type="text" name="type" id="type" value="" class="form-control">
                  </div>
                  <div class="form-group">
                      <label class="form-label">Description</label>
                      <textarea rows="3" name="description" id="description" class="form-control" placeholder="Description here..."></textarea>
                  </div>
                  <input type="hidden" name="id" id="id" value="">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" name="edit" class="btn btn-primary" value="edit complaint type">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->
<script type="text/javascript">
function editComplaintType(e) {
   $('#editComplaintTypeModal').modal('show');
   var id = $(e.target).data('id');
   var type = $(e.target).data('type');
   var description = $(e.target).data('description');

   $('#editComplaintTypeModal').find('#id').val(id);
   $('#editComplaintTypeModal').find('#type').val(type);
   $('#editComplaintTypeModal').find('#description').val(description);
}
</script>
<?php include 'inc/footer.php'; ?>
