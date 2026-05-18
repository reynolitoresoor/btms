<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$case_report = new CaseReport();
$user = new User();
$complaint = new Complaint();

$reports = $case_report->getAllCaseReports();
$complainant = $complaint->getAllComplainant();

if(isset($_POST['add'])) {
   $data = $_POST;
   $result = $case_report->add($data);
   if($result) {
     header('location: print-case.php?id='.$result);
     exit;
   }
}

if(isset($_POST['edit'])) {
   $data = $_POST;
   $result = $case_report->edit($data);
   if($result) {
     header('location: ?save=success');
     exit;
   }
}

if($_GET) {
    $data['from'] = isset($_GET['from']) ? $_GET['from'] : '';
    $data['to'] = isset($_GET['to']) ? $_GET['to'] : '';
    $reports = $case_report->getAllCaseReportsByDate($data);
} else {
    $reports = $case_report->getAllCaseReports();
    
}

$date=date_create(date('Y-m-d'));
date_sub($date,date_interval_create_from_date_string("15 days"));


$page_title = "Case Report Lists";
include 'inc/header.php';
include 'inc/sidebar.php';
?>
<style type="text/css">
    .hide-old {
        display: none;
    }
    #new {
        display: none;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Case successfully save! </p>
            </div>
            <?php endif; ?>
            <div class="d-flex flex-row justify-content-between align-items-center">
                <h1 class="fw-bold">Case Reports</h1>
                <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCaseReportModal">Create Case Report</a>
            </div>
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
                        <th>Case Number</th>
                        <th>For Complaint</th>
                        <th>Complainant/s</th>
                        <th>Respondent/s</th>
                        <th>Complaint</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($reports): foreach($reports as $r): ?>
                    <tr>
                        <td><?php echo $r['case_number']; ?></td>
                        <td><?php echo $r['for_complaint'] ?></td>
                        <td><?php echo $r['last_name'].', '.$r['first_name'].' '.$r['middle_name']; if(isset($r['witness'])){echo $r['witness'];} ?></td>
                        <td><?php echo $r['respondents']; ?></td>
                        <td><?php echo $r['complaints']; ?></td>
                        <td><?php $date = date_create($r['updated_at']); echo date_format($date, 'F d, Y h:ia'); ?></td>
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

<div class="modal fade" id="createCaseReportModal" tabindex="-1" data-bs-focus="false" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Create Case Report</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col">
                   <div class="form-group">
                      <label class="form-label">Complainant <span class="text-danger">*</span></label>
                      <select class="form-control" name="user_id" onchange="getComplaint(event)" required>
                          <option value="" selected disabled>Select Complainant</option>
                          <?php foreach($complainant as $c): ?>
                          <option value="<?php echo $c['user_id']; ?>" data-complaint="<?php echo $c['complaint']; ?>"><?php echo $c['last_name'].', '.$c['first_name'].' '.$c['middle_name']; ?></option>
                          <?php endforeach; ?>
                      </select>
                   </div> 
                </div>
                <div class="col">
                    <div class="form-group">
                        <label class="form-label">Respondents <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="respondents" placeholder="Ex. Juan Dela Cruz, Juana Dela Cruz" required />
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                       <label class="form-label">For Complaint</label>
                       <input type="text" class="form-control" id="for-complaint" value="" disabled>
                       <input type="hidden" name="complaint_id" id="complaint_id" value="">
                    </div>
                </div>
              </div>
              <div class="row">
                  <div class="col">
                      <div class="form-group">
                          <label class="form-label">Complaint <span class="text-danger">*</span></label>
                          <textarea class="form-control" rows="10" id="editor" name="complaint"></textarea>
                      </div>
                  </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="add" value="case">Save changes</button>
            </div>
          </div>
        </form>
    </div>
</div><!-- End Basic Modal-->
<div class="modal fade" id="editCaseReportModal" tabindex="-1" data-bs-focus="false" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Create Case Report</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col">
                   <div class="form-group">
                      <label class="form-label">Complainant <span class="text-danger">*</span></label>
                      <select class="form-control" name="user_id" id="user_id" onchange="getComplaint(event)" required>
                          <option value="" selected disabled>Select Complainant</option>
                          <?php foreach($complainant as $c): ?>
                          <option value="<?php echo $c['user_id']; ?>" data-complaint="<?php echo $c['complaint']; ?>"><?php echo $c['last_name'].', '.$c['first_name'].' '.$c['middle_name']; ?></option>
                          <?php endforeach; ?>
                      </select>
                   </div> 
                </div>
                <div class="col">
                    <div class="form-group">
                        <label class="form-label">Respondents <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="respondents" id="respondents" placeholder="Ex. Juan Dela Cruz, Juana Dela Cruz" required />
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                       <label class="form-label">For Complaint</label>
                       <input type="text" class="form-control" id="for-complaint" value="" disabled>
                       <input type="hidden" name="complaint_id" id="complaint_id" value="">
                    </div>
                </div>
              </div>
              <div class="row">
                  <div class="col">
                      <div class="form-group" id="old">
                          <label class="form-label">Complaint <span class="text-danger">*</span></label>
                          <textarea class="form-control complaint" id="editEditor" rows="10" name="complaint"></textarea>
                      </div>
                  </div>
                  <input type="hidden" name="id" id="id" value="">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" id="close" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="edit" value="case">Save changes</button>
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
$('#close').click(function() {
    //$('#old').addClass('hide-old');
})
var editEditor;
ClassicEditor
.create( document.querySelector( '#editor' ) )
.then( editor => {
    
} )
.catch( error => {
} );

ClassicEditor
.create( document.querySelector( '#editEditor' ) )
.then( editor => {
    editEditor = editor;
} )
.catch( error => {
} );
function editCaseReport(e) {
   $('#editCaseReportModal').modal('show');
   var id = $(e.target).data('id');
   $.ajax({
      url: "/btcms/requests/get-case-report.php",
      method: 'POST',
      data: {
        id: id
      },
      success: function(response){
        var obj = JSON.parse(response);
        $('#editCaseReportModal').find('#id').val(obj.case_number);
        $('#editCaseReportModal').find('#user_id').val(obj.user_id);
        $('#editCaseReportModal').find('#complaint_id').val(obj.complaint_id);
        $('#editCaseReportModal').find('#for-complaint').val(obj.for_complaint);
        $('#editCaseReportModal').find('#respondents').val(obj.respondents);
        $('#editCaseReportModal').find('textarea').attr('id','editor-'+id);
        //editor.setData(obj.complaints);
        // ClassicEditor
        // .create(document.querySelector('#editor-'+id) )
        // .then( editor => {
        //     editor.setData(obj.complaints);
        // } )
        // .catch( error => {
        // } );
        editEditor.setData(obj.complaints);
      }
    });
}

function getComplaint(e) {
    var complaint = $(e.target).find(':selected').data("complaint");
    $('input#for-complaint').val(complaint);
    $('input#complaint_id').val($(e.target).val());
}

</script>
<?php include 'inc/footer.php'; ?>
