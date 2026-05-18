<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$hearing_schedule = new HearingSchedules();
$user = new User();

$users = $user->getAllResidentUsers();

if($_POST) {
    $data = $_POST;
    $result = $hearing_schedule->add($data);
    if(!$result->errors) {
        header('location: hearing-schedules.php?hearing_save=success');
        exit;
    }
}


$page_title = "File Complaint";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-8">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Hearing schedule successfully created.</p>
            </div>
            <?php endif; ?>
            <?php if(isset($result->errors)): ?>
            <div class="my-3">
                <?php foreach($result->errors as $error): ?>
                <p class="text-danger"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Create Hearing Schedule</h1>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-10">
                        <div class="form-group my-3">
                            <label class="form-label">Resident Users</label>
                            <select class="form-control" name="user_id">
                                <option value="" disabled selected>Select Complainant</option>
                                <?php foreach($users as $user): ?>
                                <option value="<?php echo $user['user_id']; ?>"><?php echo $user['last_name'].', '.$user['first_name'].' '.$user['middle_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Hearing Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" placeholder="Hearing title" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea rows="8" name="description" class="form-control" placeholder="Description here..."></textarea>
                        </div>
                        <div class="col d-flex flex-row gap-2">
                            <div class="form-group my-3" style="width: 50%;">
                                <label class="form-label">Schedule Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="schedule_date" placeholder="Schedule date" required>
                            </div> 
                            <div class="form-group my-3" style="width: 50%;">
                                <label class="form-label">Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" name="time" placeholder="Hearing time" required>
                            </div> 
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