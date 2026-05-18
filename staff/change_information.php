<?php
session_start();
require "db.php";

if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit();
}

$userid = $_SESSION['user_id'];

// Fetch user details from 'details' table
$sql = "SELECT * FROM details WHERE user_id = :userid";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':userid', $userid, PDO::PARAM_INT);
$stmt->execute();
$details = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch user details from 'user' table
$sql = "SELECT * FROM user WHERE user_id = :userid";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':userid', $userid, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if user details are found
if (!$details || !$user) {
    echo "User details not found.";
    exit();
}

$firstname = $details['firstname'];
$lastname = $details['lastname'];
$age = $details['age'];
$email = $details['email'];
$birthdate = $details['birthdate'];
$username = $user['username'];
$password = $user['password'];
$date = $user['date_created'];

// Function to update user information
function updateUser($userid, $newFirstName, $newLastName, $newAge, $newBirthdate, $newUsername, $newPassword)
{
    global $pdo;

    try {
        // Update profile information
        $stmt = $pdo->prepare("UPDATE details SET firstname = ?, lastname = ?, age = ?, birthdate = ? WHERE user_id = ?");
        $stmt->execute([$newFirstName, $newLastName, $newAge, $newBirthdate, $userid]);

        // Update username and password
        $stmt = $pdo->prepare("UPDATE user SET username = ?, password = ? WHERE user_id = ?");
        $stmt->execute([$newUsername, password_hash($newPassword, PASSWORD_DEFAULT), $userid]);

        return true; // Successfully updated user
    } catch (PDOException $e) {
        return false; // Failed to update user
    }
}

// Check if the form for updating user information is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["updateUser"])) {
    $newFirstName = $_POST["newFirstName"];
    $newLastName = $_POST["newLastName"];
    $newAge = $_POST["newAge"];
    $newBirthdate = $_POST["newBirthdate"];
    $newUsername = $_POST["newUsername"];
    $newPassword = $_POST["newPassword"];

    if (updateUser($userid, $newFirstName, $newLastName, $newAge, $newBirthdate, $newUsername, $newPassword)) {
        // User information updated successfully, redirect to prevent form resubmission
        header("location: change_information.php");
        exit();
    } else {
        // Failed to update user information, you may redirect or display an error message
        echo '<script>alert("Failed to update user information.");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile and Information Change</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="..\..\css\style_sb.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"> <!-- Include Font Awesome CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
        }

        .card-text {
            font-size: 1.4rem;
        }

        .font-weight-bold {
            font-weight: bold;
            font-size: 1.5rem;
        }

        .btn-primary {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<?php include "sidebar.php"?>
    <div class="container">
        <!-- Display User Information -->
        <?php if (isset($firstname) && isset($lastname) && isset($age)): ?>
            <div class="card mt-3">
                <div class="card-body">
                    <h2 class="text-center">User Profile</h2>
                    <p class="card-text"><span class="font-weight-bold">First Name:</span> <?php echo $firstname; ?></p>
                    <p class="card-text"><span class="font-weight-bold">Last Name:</span> <?php echo $lastname; ?></p>
                    <p class="card-text"><span class="font-weight-bold">Age:</span> <?php echo $age; ?></p>
                    <p class="card-text"><span class="font-weight-bold">Birthdate:</span> <?php echo $birthdate; ?></p>
                    <p class="card-text"><span class="font-weight-bold">Email:</span> <?php echo $email; ?></p>
                    <p class="card-text"><span class="font-weight-bold">Username:</span> <?php echo $username; ?></p>
                    <p class="card-text"><span class="font-weight-bold">Date Created:</span> <?php echo $date; ?></p>
                    <!-- Add other details as needed -->
                </div>
            </div>
        <?php endif; ?>

        <!-- Form to Update User Information -->
        <div class="card mt-3">
            <div class="card-body">
                <h2 class="text-center">Update Information</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="newFirstName">New First Name:</label>
                        <input type="text" class="form-control" id="newFirstName" name="newFirstName" value="<?php echo $firstname; ?>">
                    </div>
                    <div class="form-group">
                        <label for="newLastName">New Last Name:</label>
                        <input type="text" class="form-control" id="newLastName" name="newLastName" value="<?php echo $lastname; ?>">
                    </div>
                    <div class="form-group">
                        <label for="newAge">New Age:</label>
                        <input type="text" class="form-control" id="newAge" name="newAge" value="<?php echo $age; ?>">
                    </div>
                    <div class="form-group">
                        <label for="newBirthdate">New Birthdate:</label>
                        <input type="text" class="form-control" id="newBirthdate" name="newBirthdate" value="<?php echo $birthdate; ?>">
                    </div>
                    <div class="form-group">
                        <label for="newUsername">New Username:</label>
                        <input type="text" class="form-control" id="newUsername" name="newUsername" value="<?php echo $username; ?>">
                    </div>
                    <div class="form-group">
                        <label for="newPassword">New Password:</label>
                        <input type="password" class="form-control" id="newPassword" name="newPassword">
                    </div>
                    <button type="submit" class="btn btn-primary" name="updateUser">Update</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Include Bootstrap and other scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
</body>
</html>
