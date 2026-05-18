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
    $result = $purok->add($data);

    if($result) {
        header('location: ?save=success');
        exit;
    }
}

if(isset($_POST['edit'])) {
    $data = $_POST;
    $result = $purok->edit($data);

    if($result) {
        header('location: ?edit=success');
        exit;
    }
}


$page_title = "Purok";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Purok successfully created! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($_GET['edit'])): ?>
            <div class="my-3">
                <p class="text-success">Purok successfully updated! </p>
            </div>
            <?php endif; ?>
            <div class="d-flex flex-row justify-content-between align-items-center">
                <h1 class="fw-bold">Purok</h1>
                <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createPurokModal">Create Purok</a>
            </div>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Purok</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($puroks): foreach($puroks as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo $p['purok']; ?></td>
                        <td><?php echo $p['description']; ?></td>
                        <td>
                            <a class="text-primary" data-id="<?php echo $p['id'] ?>" data-purok="<?php echo $p['purok'] ?>" data-description="<?php echo $p['description'] ?>" onclick="editPurok(event)"><i class="bi bi-pencil"></i>Edit</a>
                            <a onclick="return confirm('Are you sure you want to delete this purok?')" href="/btcms/barangay-secretary/delete-purok.php?id=<?php echo $p['id']; ?>" class="text-danger" title="Delete Purok"><i class="bi bi-trash"></i>Delete</a>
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
<div class="modal fade" id="createPurokModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Create Purok</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                  <div class="form-group">
                      <label class="form-label">Purok Name</label>
                      <input type="text" name="purok" class="form-control">
                  </div>
                  <div class="form-group">
                      <label class="form-label">Description <span class="text-danger">*</span></label>
                      <textarea rows="3" name="description" class="form-control" placeholder="Description here..."></textarea>
                  </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" name="add" class="btn btn-primary" value="add purok">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->
<!-- Edit status modal -->
<div class="modal fade" id="editPurokModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Edit Purok</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                  <div class="form-group">
                      <label class="form-label">Purok Name</label>
                      <input type="text" name="purok" id="purok" value="" class="form-control">
                  </div>
                  <div class="form-group">
                      <label class="form-label">Description <span class="text-danger">*</span></label>
                      <textarea rows="3" name="description" id="description" class="form-control" placeholder="Description here..."></textarea>
                  </div>
                  <input type="hidden" name="id" id="id" value="">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" name="edit" class="btn btn-primary" value="add purok">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->
<script type="text/javascript">
function editPurok(e) {
   $('#editPurokModal').modal('show');
   var id = $(e.target).data('id');
   var purok = $(e.target).data('purok');
   var description = $(e.target).data('description');

   $('#editPurokModal').find('#id').val(id);
   $('#editPurokModal').find('#purok').val(purok);
   $('#editPurokModal').find('#description').val(description);
}
</script>
<?php include 'inc/footer.php'; ?>
