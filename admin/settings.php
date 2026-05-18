<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$user = new User();
$setting = new Settings();
$user_type = new UserType();

$user_types = $user_type->getTypes();

if($_POST) {
   $data = $_POST;
   $result = $setting->add($data);
   if($result) {
      header('location: ?save=success');
      exit;
   }
}

$page_title = "Settings";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-8">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Settings successfully save! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($result->errors)): ?>
            <div class="my-3">
                <?php foreach($result->errors as $error): ?>
                <p class="text-danger"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Settings</h1>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-10">
                        <div class="form-group my-3">
                            <label class="form-label">User Type <span class="text-danger">*</span></label>
                            <select class="form-control" name="field" required>
                                <option value="" disabled selected>Select User</option>
                                <?php foreach($user_types as $u): ?>
                                <option value="<?php echo $u['id']; ?>">
                                    <?php echo $u['type'];?>       
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Primary Color <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="value" placeholder="Color ex. #4154f1" required>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'inc/footer.php'; ?>