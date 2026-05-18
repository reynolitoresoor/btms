<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}
$user = new User();
$profile = $user->getProfileImage($userdata['user_id']);
$user_data = $user->getUserData($userdata['user_id']);

if($_POST) {
    $data = $_POST;
    $profile = $user->updateProfileImage($userdata['user_id']);
    $update_profile = $user->updateProfile($data, $userdata['user_id']);
    $_SESSION['user_data']['profile'] = $profile;
    header('location: ?save=success');
}
$page_title = "Profile";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-8">
            <?php if(isset($update_profile)): ?>
            <div class="my-3">
                <p class="text-success">Profile successfully updated!</p>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Profile</h1>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <?php if(!isset($update_profile)): ?>
                            <img class="img-responsive" id="profile-image" src="<?= !empty($user_data['profile']) ? $user_data['profile'] : '../images/profile.png';  ?>" width="150px" />
                            <?php else: ?>
                            <img class="img-responsive" id="profile-image" src="<?= $update_profile;  ?>" width="150px" />
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Profile Image</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="file" id="profile" onchange="loadFile(event)" name="profile">
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group my-3">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="first_name" placeholder="First name" required value="<?= isset($user_data['first_name']) ? $user_data['first_name'] : '' ?>">
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Middle Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="middle_name" placeholder="Middle name" required value="<?= isset($user_data['middle_name']) ? $user_data['last_name'] : '' ?>">
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" placeholder="Username" required value="<?= isset($user_data['username']) ? $user_data['username'] : '' ?>">
                        </div> 
                    </div>
                    <div class="col-6">
                        <div class="form-group my-3">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="last_name" placeholder="Last name" required value="<?= isset($user_data['last_name']) ? $user_data['last_name'] : ''; ?>">
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" placeholder="Email" required value="<?= isset($user_data['email']) ? $user_data['email'] : '' ?>">
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Contact Number</label>
                            <input type="text" class="form-control" name="contact_no" placeholder="Contact Number" required value="<?= isset($user_data['contact_no']) ? $user_data['contact_no'] : '' ?>">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group my-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" placeholder="Address" value="<?= isset($user_data['address']) ? $user_data['address'] : '' ?>">
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
var loadFile = function(event) {
    var output = document.getElementById('profile-image');
    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = function() {
      URL.revokeObjectURL(output.src) // free memory
    }
  };
</script>
<?php include 'inc/footer.php'; ?>