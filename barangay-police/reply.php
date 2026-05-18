<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$message = new Message();
if(isset($_GET['id'])){
  $id = $_GET['id'];
  $messages = $message->getMessage($id, $userdata['user_id']);
}

if($_POST) {
  $data = $_POST;
  $reply = $message->sendReply($data);
  if($reply) {
    header('location: ?id='.$id.'&save=true');
    exit;
  }
}
$page_title = "Reply Message";
include 'inc/header.php';
include 'inc/sidebar.php'
?>
<style type="text/css">
  .my-message {
    position: relative;
    right: -230px
  }
  .not-my-message {

  }
  .my-message .message {
    background-color: #0d6efd;
  }
  .not-my-message .message {
    background-color: #012970;
  }
</style>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['delete'])): ?>
            <div class="my-3">
                <p class="text-success">Reply successfully delete! </p>
            </div>
            <?php endif; ?>
            <?php if(isset($_GET['save'])): ?>
            <div class="my-3">
                <p class="text-success">Reply successful! </p>
            </div>
            <?php endif; ?>
            <h1 class="fw-bold">Messages</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-8">
           <div class="mt-3">
              <div class="row">
                <?php foreach($messages as $m):
                ?>
                <div class="<?php $user_id = $userdata['user_id']; if(empty($m['reply_id'])){echo 'my-message';}else{echo 'not-my-message';} ?>">
                  <div class="p-2 mt-2 rounded message" style="width: 60%;">
                    <img class="img-responsive p-1" width="40px" height="40px" src="<?php echo !empty($m['profile']) ? $m['profile'] : 'uploads/images/profile.png'; ?>" style="border-radius: 100%" /><span class="text-light"><?php echo $m['last_name'].', '.$m['first_name'].' '.$m['middle_name']; ?></span>
                    <p class="text-light"><?php echo $m['message']; ?></p>
                  </div>
                </div>
                <?php endforeach; ?>
                <form class="mt-2" method="POST" action="">
                  <div class="row">
                    <div class="col-12">
                      <div class="form-group">
                        <textarea class="form-control" name="reply" id="reply" rows="3" placeholder="Your reply..."></textarea>
                        <input type="hidden" name="reply_id" value="<?php echo isset($id) ? $id : 0; ?>">
                        <input type="hidden" name="user_id" value="<?php echo $userdata['user_id']; ?>">
                      </div>
                      <div class="form-group mt-2">
                        <button type="submit" class="btn btn-primary">Send Reply</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
        </div>
    </div>
</div>
<?php include 'inc/footer.php'; ?>
<script type="text/javascript">
  $(document).ready(function() {
    $('#add-customer').click(function() {
      $('#addCustomerModal').modal('show');
    });
  });
  function editCustomer(customer_id) {
    $.ajax({
       type: 'POST',
       url: '<?php echo base_url(); ?>requests/get-customer/'+customer_id,
       success: function(data) {
          if(data) {
            var obj = JSON.parse(data);
            $('#edit-form').find('#username').val(obj[0].username);
            $('#edit-form').find('#email').val(obj[0].email);
            $('#edit-form').find('#first-name').val(obj[0].first_name);
            $('#edit-form').find('#middle-name').val(obj[0].middle_name);
            $('#edit-form').find('#last-name').val(obj[0].last_name);
            $('#edit-form').find('#contact-no').val(obj[0].contact_no);
            $('#edit-form').find('#address').val(obj[0].address);
            $('#edit-form').find('#account-number').val(obj[0].account_number);
            $('#edit-form').find('#customer-id').val(obj[0].id);
            $('#editCustomerModal').modal('show');
          }
       }
    });
  }
</script>