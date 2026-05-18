<!DOCTYPE html
<html langen">

<head>
 <meta charset="UTF8">
    <meta name="port" content="=device-width initial-scale=.0">
    <title>Complaint History</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="..\..\css\style_sb.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"> <!-- Include Font Awesome CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
<?php include "sidebar.php"?>
    <!-- Display Complaint History -->
    <div class="container mt-5">
        <h2>Complaint History</h2>

        <?php
session_start();
require_once "db.php";
$userid = $_SESSION['user_id'];

// Replace these table names with your actual table names
$complaintsTable = "complaintf";
$detailsTable = "details";

$query = "SELECT $complaintsTable.complaint_id, 
            $complaintsTable.user_id, 
            $detailsTable.firstname, 
            $detailsTable.lastname, 
            $detailsTable.age, 
            $detailsTable.birthdate, 
            $detailsTable.purok,
            $detailsTable.email,
            $complaintsTable.complaint_type, 
            $complaintsTable.subject,
            $complaintsTable.description, 
            $complaintsTable.status,
            $complaintsTable.c_date
            FROM $complaintsTable
            JOIN $detailsTable ON 
            $complaintsTable.user_id = $detailsTable.user_id WHERE $complaintsTable.user_id = $userid";

// Perform the query
$result = mysqli_query($conn, $query);

// Check for errors in the query
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch data into an associative array using a while loop
$complaints = array();
while ($row = mysqli_fetch_assoc($result)) {
    $complaints[] = $row;
}

// Close the database connection
mysqli_close($conn);
?>


        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Complaint ID</th>
                    <th scope="col">User ID</th>
                    <th scope="col">Full Name</th>
                    <th scope="col">Age</th>
                    <th scope="col">DOB</th>
                    <th scope="col">Purok</th>
                    <th scope="col">Email</th>
                    <th scope="col">Complaint Type</th>
                    <th scope="col">Subject of Complaint</th>
                    <th scope="col">Complaint Details</th>
                    <th scope="col">Status</th>
                    <th scope="col">Complaint Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($complaints as $complaint): ?>
                    <tr>
                        <td><?php echo $complaint['complaint_id']; ?></td>
                        <td><?php echo $complaint['user_id']; ?></td>
                        <td><?php echo $complaint['firstname'] . ' ' . $complaint['lastname']; ?></td>
                        <td><?php echo $complaint['age']; ?></td>
                        <td><?php echo $complaint['birthdate']; ?></td>
                        <td><?php echo $complaint['purok']; ?></td>
                        <td><?php echo $complaint['email']; ?></td>
                        
                        <td><?php echo $complaint['complaint_type']; ?></td>
                        <td><?php echo $complaint['subject']; ?></td>
                        <td><?php echo $complaint['description']; ?></td>
                        <td><?php echo $complaint['status']; ?></td>
                        <td><?php echo $complaint['c_date']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>