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
$user = new User();

if(isset($_POST['add'])) {
    $data = $_POST;
    $result = $user->createAccount($data);
    if($result) {
        header('location: ?save=success');
        exit;
    }
}

if(isset($_POST['edit'])) {
    $data = $_POST;
    $result = $user->updateUser($data);
    if($result) {
        header('location: ?save=success');
        exit;
    }
}

if(isset($_GET['save'])) {
   $users = $user->getUsersOrderDescending();
} else {
   $users = $user->getUsers();
}


$page_title = "Users";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Users successfully updated! </p>
            </div>
            <?php endif; ?>
            <div class="d-flex flex-row justify-content-between align-items-center">
                <h1 class="fw-bold">Users</h1>
                <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">Create User</a>
            </div>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Profile</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact #</th>
                        <th>Address</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($users): foreach($users as $c): 
                        if($c['type'] != 1):
                    ?>
                    <tr>
                        <td><?php echo $c['user_id']; ?></td>
                        <td><img class="img-responsive rounded-circle" width="50px" height="50px" src="<?php echo !empty($c['profile']) ? $c['profile'] : '../images/profile.png'; ?>" /></td>
                        <td><?php echo $c['username']; ?></td>
                        <td><?php echo $c['last_name'].', '.$c['first_name'].' '.$c['middle_name']; ?></td>
                        <td><?php echo $c['email']; ?></td>
                        <td><?php echo $c['contact_no']; ?></td>
                        <td><?php echo $c['address']; ?></td>
                        <td><?php 
                            if($c['type'] == 2) {
                                echo 'Barangay Captain';
                            } else if($c['type'] == 3) {
                                echo 'Barangay Councilor';
                            } else if($c['type'] == 4) {
                                echo 'Barangay Secretary';
                            } else if($c['type'] == 5) {
                                echo 'Barangay Police';
                            } else if($c['type'] == 6) {
                                echo 'Resident';
                            } else {
                                echo 'Staff';
                            }
                        ?></td>
                        <td><?php if($c['online'] == 0){echo '<span class="text-danger">Offline</span>';} else {echo '<span class="text-success">Online</span>';} ?></td>
                        <td><?php $date = date_create($c['date_created']); echo date_format($date, 'F d, Y h:ia'); ?></td>
                        <td>
                            <a class="text-primary" data-id="<?php echo $c['user_id'] ?>" onclick="editUser(event)"><i class="bi bi-pencil"></i>Edit</a>
                            <a onclick="return confirm('Are you sure you want to delete this user?')" href="/btcms/admin/delete-user.php?id=<?php echo $c['user_id']; ?>" class="text-danger" title="Delete User"><i class="bi bi-trash"></i>Delete</a>
                        </td>
                    </tr>
                    <?php endif; endforeach; else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No data available.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create status modal -->
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Create User</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group my-3">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="first_name" placeholder="First name" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Middle Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="middle_name" placeholder="Middle name" required>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" placeholder="Username" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Position <span class="text-danger">*</span></label>
                            <select class="form-control" name="type" required>
                                <option value="" selected disabled>Select Position</option>
                                <option value="1">Administrator</option>
                                <option value="2">Barangay Captain</option>
                                <option value="3">Barangay Councilor</option>
                                <option value="4">Barangay Secretary</option>
                                <option value="5">Barangay Police</option>
                                <option value="6">Resident</option>
                                <option value="7">Staff</option>
                            </select>
                        </div>  
                        <div class="form-group my-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" placeholder="Address">
                        </div>  
                    </div>
                    <div class="col-6">
                        <div class="form-group my-3">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="last_name" placeholder="Last name" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" placeholder="Password" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Contact Number </label>
                            <input type="text" class="form-control" name="contact_no" placeholder="Contact number">
                        </div> 
                    </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="add" value="user">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->

<!-- Edit User modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Edit User</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group my-3">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="first_name" id="first_name" placeholder="First name" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Middle Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="middle_name" id="middle_name" placeholder="Middle name" required>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" id="username" placeholder="Username" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Position <span class="text-danger">*</span></label>
                            <select class="form-control" name="type" id="type" required>
                                <option value="" selected disabled>Select Position</option>
                                <option value="1">Administrator</option>
                                <option value="2">Barangay Captain</option>
                                <option value="3">Barangay Councilor</option>
                                <option value="4">Barangay Secretary</option>
                                <option value="5">Barangay Police</option>
                                <option value="6">Resident</option>
                                <option value="6">Staff</option>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" id="address" placeholder="Address">
                        </div>  
                    </div>
                    <div class="col-6">
                        <div class="form-group my-3">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Last name" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Password">
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Contact Number </label>
                            <input type="text" class="form-control" name="contact_no" id="contact_no" placeholder="Contact number">
                        </div> 
                        <input type="hidden" name="user_id" id="user_id" value="">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="edit" value="user">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->
<script type="text/javascript">
function editUser(e) {
   $('#editUserModal').modal('show');
   var user_id = $(e.target).data('id');
   
   $.ajax({
      url: "/btcms/requests/get-user.php",
      method: 'POST',
      data: {
        user_id: user_id
      },
      success: function(response){
        var obj = JSON.parse(response);
        $('#editUserModal').find('#user_id').val(obj.user_id);
        $('#editUserModal').find('#first_name').val(obj.first_name);
        $('#editUserModal').find('#last_name').val(obj.last_name);
        $('#editUserModal').find('#middle_name').val(obj.middle_name);
        $('#editUserModal').find('#email').val(obj.email);
        $('#editUserModal').find('#username').val(obj.username);
        $('#editUserModal').find('#address').val(obj.address);
        $('#editUserModal').find('#contact_no').val(obj.contact_no);
        $('#editUserModal').find('#type').val(obj.type);
      }
    });
}
</script>
<?php include 'inc/footer.php'; ?>
