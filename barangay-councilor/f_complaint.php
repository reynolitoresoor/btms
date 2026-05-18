<?php
require_once "db.php";

// Start or resume the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page or display an error message
    header("Location: login.php");
    exit();
}

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function submitFormToDatabase($user_id, $complaintType, $subject, $complaintDetails, $fileAttachment)
{
    global $conn;

    // Generate auto-incremented complaint number
    $stmt = $conn->prepare("INSERT INTO complaintf (user_id, complaint_type, subject, description, file_upload, status, c_date) VALUES (?, ?, ?, ?, IFNULL(?, ''), 'Pending', NOW())");

    // Check if the prepare statement is successful
    if (!$stmt) {
        die("Error in SQL query: " . $conn->error);
    }

    // Change "ssss" to "ssssb", and add default value for $fileAttachment
    $stmt->bind_param("ssssb", $user_id, $complaintType, $subject, $complaintDetails, $fileAttachment);

    // Insert data into the database
    if ($stmt->execute()) {
        $complaintNumber = $conn->insert_id; // Get the auto-incremented ID
        return $complaintNumber;
    } else {
        die("Error executing query: " . $stmt->error);
    }
}
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $complaintType = $_POST["complaint_type"];
    $subject = $_POST["subject"];
    $complaintDetails = $_POST["description"];

    // File handling
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["file_upload"]["name"]);

    if (move_uploaded_file($_FILES["file_upload"]["tmp_name"], $targetFile)) {
        $fileAttachment = $targetFile;
    } else {
        $fileAttachment = null; // You may handle the file upload error as needed
    }

    // Retrieve user ID from the session
    $user_id = $_SESSION['user_id'];

    // Call the function to insert data into the database
    $complaintNumber = submitFormToDatabase($user_id, $complaintType, $subject, $complaintDetails, $fileAttachment);

    if ($complaintNumber) {
        // Redirect to the complaint history page
        echo "<script>
                alert('Complaint filed successfully! Click OK to continue.');
                window.location.href = 'dashboard.php';
              </script>";
        exit(); // Ensure that no further code is executed after the redirect
    } else {
        echo "Error filing the complaint. Please try again.";
    }
}

// Close the database connection
$conn->close();
?>
