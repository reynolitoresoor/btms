<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$case_resolution = new CaseResolutions();
$case_report = new CaseReport();
$user = new User();
$complaint = new Complaint();

$complainant = $complaint->getAllComplainant();
$officials = $user->getAllOfficials();
$case_reports = $case_report->getAllCaseReports();

if(isset($_POST['add'])) {
   $data = $_POST;
   $data['officials'] = implode(',', $data['officials']);
   $result = $case_resolution->add($data);
   if($result) {
     header('location: print-resolution.php?id='.$result);
     exit;
   }
}

if(isset($_POST['edit'])) {
   $data = $_POST;
   $data['officials'] = implode(',', $data['officials']);
   $result = $case_resolution->edit($data);
   if($result) {
     header('location: ?save=success');
     exit;
   }
}

if($_GET) {
    $data['from'] = isset($_GET['from']) ? $_GET['from'] : '';
    $data['to'] = isset($_GET['to']) ? $_GET['to'] : '';
    $reports = $case_resolution->getAllResolvedCasesByDate($data);
} else {
    $reports = $case_resolution->getAllResolvedCases();
    
}

$date=date_create(date('Y-m-d'));
date_sub($date,date_interval_create_from_date_string("15 days"));

$page_title = "Resolved Cases";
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
                <p class="text-success">Resolution successfully save! </p>
            </div>
            <?php endif; ?>
            <div class="d-flex flex-row justify-content-between align-items-center">
                <h1 class="fw-bold">Resolved Cases</h1>
                <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCaseReportModal">Create Case Resolution</a>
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
                        <th>Complaint</th>
                        <th>Resolution</th>
                        <th>Date</th>
                        <th>Print</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($reports): foreach($reports as $r): ?>
                    <tr>
                        <td><?php echo $r['case_number']; ?></td>
                        <td><?php echo $r['complaint'] ?></td>
                        <td><?php echo $r['resolution']; ?></td>
                        <td><?php $date = date_create($r['updated_at']); echo date_format($date, 'F d, Y h:ia'); ?></td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="print-resolution.php?id=<?php echo $r['case_resolution_id']; ?>" class="text-primary"></i>Print Case</a>
                            
                        </td>
                        <td>
                            <a class="text-primary" data-id="<?php echo $r['case_resolution_id'] ?>" onclick="editCaseResolution(event)"><i class="bi bi-pencil"></i>Edit</a>
                            <a class="text-danger" onclick="return confirm('Are you sure you want to delete this resolution?')" href="/btcms/barangay-captain/delete-case-resolution.php?id=<?php echo $r['case_resolution_id']; ?>" class="text-danger" title="Delete Case Report"><i class="bi bi-trash"></i>Delete</a>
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

<div class="modal fade" id="createCaseReportModal" tabindex="-1" data-bs-focus="false" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title text-light">Create Case Resolution</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col">
                   <div class="form-group">
                      <label class="form-label">Barangay Officials <span class="text-danger">*</span></label>
                      <?php foreach($officials as $o): ?>
                      <div class="form-check">
                          <input class="form-check-input offcials" type="checkbox" name="officials[]" value="<?php echo $o['user_id'] ?>">
                          <label class="form-check-label"><?php echo $o['first_name'].' '.$o['last_name']; ?></label>
                      </div>
                      <?php endforeach; ?>
                   </div> 
                </div>
                <div class="col">
                    <div class="form-group">
                      <label class="form-label">Complaints <span class="text-danger">*</span></label>
                      <select class="form-control" name="complaint_id" required>
                          <option value="" selected disabled>Select Complaint</option>
                          <?php foreach($case_reports as $c): ?>
                          <option value="<?php echo $c['case_number']; ?>"><?php echo $c['for_complaint']; ?></option>
                          <?php endforeach; ?>
                      </select>
                   </div> 
                </div>
              </div>
              <div class="row">
                  <div class="col">
                      <div class="form-group">
                          <label class="form-label">Complaint <span class="text-danger">*</span></label>
                          <textarea class="form-control" rows="10" id="editor" name="resolutions"></textarea>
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
              <h5 class="modal-title text-light">Edit Case Resolution</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col">
                   <div class="form-group">
                      <label class="form-label">Barangay Officials <span class="text-danger">*</span></label>
                      <?php foreach($officials as $o): ?>
                      <div class="form-check">
                          <input class="form-check-input edit-officials" type="checkbox" name="officials[]" value="<?php echo $o['user_id'] ?>">
                          <label class="form-check-label"><?php echo $o['first_name'].' '.$o['last_name']; ?></label>
                      </div>
                      <?php endforeach; ?>
                   </div> 
                </div>
                <div class="col">
                    <div class="form-group">
                      <label class="form-label">Complaints <span class="text-danger">*</span></label>
                      <select class="form-control" name="complaint_id" id="complaint_id" required>
                          <option value="" selected disabled>Select Complaint</option>
                          <?php foreach($case_reports as $c): ?>
                          <option value="<?php echo $c['case_number']; ?>"><?php echo $c['for_complaint']; ?></option>
                          <?php endforeach; ?>
                      </select>
                   </div> 
                   <div class="form-group">
                       <label class="form-label">Update Status</label>
                       <select class="form-control" name="status">
                           <option value="" disabled selected>Select Status</option>
                           <option value="1">Resolved Case</option>
                           <option value="2">Unsolved Case</option>
                       </select>
                   </div>
                </div>
              </div>
              <div class="row">
                  <div class="col">
                      <div class="form-group">
                          <label class="form-label">Complaint <span class="text-danger">*</span></label>
                          <textarea class="form-control" rows="10" id="editEditor" name="resolutions"></textarea>
                      </div>
                  </div>
              </div>
              <input type="hidden" name="id" id="id" value="">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
    $("#datepicker").datepicker();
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
function editCaseResolution(e) {
   $('#editCaseReportModal').modal('show');
   var id = $(e.target).data('id');
   var officials = document.querySelectorAll('.edit-officials'); 
   $.ajax({
      url: "/btcms/requests/get-case-resolution.php",
      method: 'POST',
      data: {
        id: id
      },
      success: function(response){
        var obj = JSON.parse(response);
        $('.edit-officials').val();
        $('#editCaseReportModal').find('#id').val(obj.id);
        $('#editCaseReportModal').find('#user_id').val(obj.user_id);
        $('#editCaseReportModal').find('#complaint_id').val(obj.complaint_id);
        $('#editCaseReportModal').find('#for-complaint').val(obj.for_complaint);
        $('#editCaseReportModal').find('#respondents').val(obj.respondents);
        $('#editCaseReportModal').find('textarea').attr('id','editor-'+id);
        var official = obj.officials.split(',');
        
        for(var i = 0; i < officials.length; i++) {
            for(var c = 0; c < official.length; c++) {
               if($(officials[i]).val() === official[c]) {
                  $(officials[i]).attr('checked',true);
               }
            }
        }
        //editor.setData(obj.complaints);
        // ClassicEditor
        // .create(document.querySelector('#editor-'+id) )
        // .then( editor => {
        //     editor.setData(obj.complaints);
        // } )
        // .catch( error => {
        // } );
        editEditor.setData(obj.resolution);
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
