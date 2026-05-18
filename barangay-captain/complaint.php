<?php
session_start();

// Include your database connection file
include 'db.php';

// Check if the form is submitted for submitting a complaint
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_complaint'])) {
    // Get complaint details from the form
    $name = $_POST['name'];
    $purok = $_POST['purok'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];

    // Assume user_id is obtained from the session (you may need to adjust this based on your authentication method)
    $user_id = $_SESSION['user_id'];

    // File upload handling (customize as per your needs)

    try {
      $insertStmt = $pdo->prepare("INSERT INTO complaintf (user_id, name, purok, subject, description) VALUES (?, ?, ?, ?, ?)");
      $insertStmt->execute([$user_id, $name, $purok, $subject, $description]);
  
      // Redirect to the complaints page or another destination
      header("location: complaint.php");
      exit();
  } catch (PDOException $e) {
      echo "Error: " . $e->getMessage();
  }
  }

// Fetch complaints from the database
$stmt = $pdo->query("SELECT * FROM complaintf ORDER BY c_date DESC");
$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints</title>
    <style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

form {
    max-width: 600px;
    margin: 20px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input[type="text"],
textarea,
input[type="file"] {
    width: 100%;
    padding: 8px;
    margin-bottom: 16px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

textarea {
    resize: vertical;
}

input[type="submit"] {
    background-color: #4caf50;
    color: #fff;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #45a049;
}


    </style>
</head>
<body>

<h2>Complaints</h2>

  <!-- Display existing complaints -->
  <h3>Existing Complaints:</h3>
<?php if (count($complaints) > 0): ?>
    <ul>
        <?php foreach ($complaints as $complaint): ?>
            <li>
                <strong>Subject:</strong> <?php echo htmlspecialchars($complaint['subject']); ?><br>
                <strong>Description:</strong> <?php echo htmlspecialchars($complaint['description']); ?><br>
                <strong>Status:</strong> <?php echo htmlspecialchars($complaint['status']); ?><br>
                <!-- Add more details as needed -->
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No complaints found.</p>
<?php endif; ?>

<!-- Complaint submission form -->
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <label for="name">Your Name:</label>
    <input type="text" name="name" required><br>

    <label for="purok">Purok:</label>
    <input type="text" name="purok" required><br>

    <label for="subject">Subject:</label>
    <input type="text" name="subject" required><br>

    <label for="description">Description:</label>
    <textarea name="description" rows="4" cols="50" required></textarea><br>

    <!-- File upload input (customize as per your needs) -->
    <label for="file_upload">File Upload:</label>
    <input type="file" name="file_upload"><br>

    <input type="submit" name="submit_complaint" value="Submit Complaint">
</form>

<hr>


</body>
</html>