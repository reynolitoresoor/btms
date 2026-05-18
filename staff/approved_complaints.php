<?php
session_start();
require_once "db.php"; // Assuming you have a database connection script

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=true");
    exit;
}

// Fetch pending complaints from the database
$query = "SELECT * FROM complaintf WHERE status = 'Approved'AND user_id = " . $_SESSION['user_id'];
$result = mysqli_query($conn, $query);

// Fetch data into an associative array
$pendingComplaints = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="..\..\css\style_sb.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"> <!-- Include Font Awesome CSS -->
    <title>Pending Complaints</title>
</head>

<body>
<?php include "sidebar.php"?>
    <div class="container mt-5">
        <h2>Pending Complaints</h2>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Complaint ID</th>
                    <th scope="col">User ID</th>
                    <th scope="col">Complaint Type</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Description</th>
                    <th scope="col">File Upload</th>
                    <th scope="col">Complaint Date</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingComplaints as $complaint) : ?>
                    <tr>
                        <th scope="row"><?php echo $complaint['complaint_id']; ?></th>
                        <td><?php echo $complaint['user_id']; ?></td>
                        <td><?php echo $complaint['complaint_type']; ?></td>
                        <td><?php echo $complaint['subject']; ?></td>
                        <td><?php echo $complaint['description']; ?></td>
                        <td><?php echo $complaint['file_upload']; ?></td>
                        <td><?php echo $complaint['c_date']; ?></td>
                        <td><?php echo $complaint['status']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Include Bootstrap and other scripts -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

</body>

</html>
