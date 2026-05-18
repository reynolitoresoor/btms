<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Form</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="..\..\css\style_sb.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <!-- Include Font Awesome CSS -->
 

</head>

<body>
    <?php include "sidebar.php" ?>

    <div class="container container-small center-container">
        <h2 class="text-center">File a Complaint</h2>

        <form id="complaintForm" enctype="multipart/form-data" action="f_complaint.php" method="post">
            <div class="form-group">
                <label for="complaintType">Complaint Type:</label>
                <input type="text" class="form-control" id="complaint_type" name="complaint_type" required>
                    <!-- Add more options as needed -->
                
            </div>

            <div class="form-group">
                <label for="subject">Subject of Complaint:</label>
                <input type="text" class="form-control" id="subject" name="subject" required>
            </div>

            <div class="form-group">
                <label for="complaintDetails">Complaint Details:</label>
                <textarea class="form-control" id="complaintDetails" name="description" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label for="fileAttachment">File Attachment:</label>
                <input type="file" class="form-control-file" id="fileAttachment" name="file_upload">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Submit Complaint</button>
        </form>

        <div class="mt-3" id="complaintResult"></div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>
