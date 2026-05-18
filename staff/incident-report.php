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

if($_POST) {
    $data = $_POST;
    $result = $incident->updateMyIncident($data, $userdata['user_id']);
    if(!$result->errors) {
        header('location: ?save=success');
        exit;
    }
}


$page_title = "Report Incident";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<div class="container">
    <div class="row">
        <div class="col-8">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Incident successfully created!</p>
            </div>
            <?php endif; ?>
            <?php if(isset($result->errors)): ?>
            <div class="my-3">
                <?php foreach($result->errors as $error): ?>
                <p class="text-danger"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Report Incident</h1>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-10">
                        <div class="form-group my-3">
                            <label class="form-label">Incident <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="incident" placeholder="Incident" required>
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Upload File</label>
                            <input type="file" class="form-control" name="file" placeholder="Upload File">
                        </div> 
                        <div class="form-group my-3">
                            <label class="form-label">Purok <span class="text-danger">*</span></label>
                            <select class="form-control" name="purok">
                                <option value="" disabled selected>Select Purok</option>
                                <?php foreach($puroks as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo $p['purok']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Incident Type <span class="text-danger">*</span></label>
                            <select class="form-control" name="incident_type">
                                <option value="" disabled selected>Select Incident Type</option>
                                <?php foreach($incident_types as $ct): ?>
                                <option value="<?php echo $ct['id']; ?>"><?php echo $ct['type']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea rows="8" name="description" class="form-control" placeholder="Description here..."></textarea>
                        </div> 
                        <div class="form-group">
                            <label class="form-label">Incident Date <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="incident_date" class="form-control" required>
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