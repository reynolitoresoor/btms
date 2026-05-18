<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();
require "db.php";

// Check if the user is authenticated as an admin
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id']) || ($_SESSION['username'] !== 'admin')) {
    header("location: adlogin.php");
    exit();
}

$userid = $_SESSION['user_id'];

// Fetch user details from 'details' table
$sql = "SELECT * FROM details WHERE user_id = :userid";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':userid', $userid, PDO::PARAM_INT);
$stmt->execute();
$details = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if user details are found
if (!$details) {
    echo "User details not found.";
    exit();
}

$firstname = $details['firstname'];
$lastname = $details['lastname'];
$age = $details['age'];
$email = $details['email'];
$birthdate = $details['birthdate'];

// Fetch user details from 'user' table
$sql = "SELECT * FROM user WHERE user_id = :userid";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':userid', $userid, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if user details are found
if (!$user) {
    echo "User details not found.";
    exit();
}

$username = $user['username'];
$password = $user['password'];
$date = $user['date_created'];

// Function to update user information
function updateUser($userid, $newFirstName, $newLastName, $newAge, $newBirthdate, $newUsername, $newPassword) {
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
        header("location: admin_profile.php");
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
    <title>Admin Profile</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            background-color: #343a40;
            color: #ffffff;
            padding-top: 20px;
            padding-bottom: 20px;
            border-right: 1px solid #525252;
            height: 100vh;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            padding: 8px 16px;
            display: block;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .user-panel {
            margin-bottom: 20px;
            padding: 0 16px;
        }

        .user-panel h4 {
            margin-bottom: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding-left: 0;
        }

        .logout-btn {
            margin-top: 20px;
        }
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
    <!-- Bootstrap JavaScript and jQuery libraries -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
</head>
<body> 
<?php include "sidebar.php"?>
    <div class="container">
        <h2 class="text-center">Admin Profile</h2>

        <!-- Display User Information -->
        <?php if (isset($firstname) && isset($lastname) && isset($age)): ?>
            <div class="card mt-3">
                <div class="card-body">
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

        <!-- Button to Open Modal -->
        <button type="button" class="btn btn-primary mt-4" data-toggle="modal" data-target="#updateModal">
            Update Information
        </button>

    <!-- Modal for updating profile -->
    <div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateModalLabel">Update Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Form for updating profile -->
                    <form id="updateForm" class="update-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="form-group">
                            <label for="newFirstName">New First Name:</label>
                            <input type="text" class="form-control" id="newFirstName" name="newFirstName">
                        </div>
                        <div class="form-group">
                            <label for="newLastName">New Last Name:</label>
                            <input type="text" class="form-control" id="newLastName" name="newLastName">
                        </div>
                        <div class="form-group">
                            <label for="newAge">New Age:</label>
                            <input type="number" class="form-control" id="newAge" name="newAge">
                        </div>
                        <div class="form-group">
                            <label for="newBirthdate">New Birthdate:</label>
                            <input type="date" class="form-control" id="newBirthdate" name="newBirthdate">
                        </div>
                        <button type="submit" name="updateProfileInfo" class="btn btn-primary">Update</button>
                    </form>

                    <!-- Form for updating username and password -->
                    <form id="updateForm2" class="update-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="form-group">
                            <label for="newUsername">New Username:</label>
                            <input type="text" class="form-control" id="newUsername" name="newUsername">
                        </div>
                        <div class="form-group">
                            <label for="newPassword">New Password:</label>
                            <input type="text" class="form-control" id="newPassword" name="newPassword">
                        </div>
                        <button type="submit" name="updateUsernamePassword" class="btn btn-primary">Update</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <!-- Optionally, you can include a Save Changes button here if needed -->
                </div>
            </div>
        </div>
    </div>
<!-- Bootstrap JavaScript and jQuery libraries -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

<script>

    // Function to update user details using AJAX
    function updateUserDetails() {
        var newFirstName = $('#newFirstName').val();
        var newLastName = $('#newLastName').val();
        var newAge = $('#newAge').val();
        var newBirthdate = $('#newBirthdate').val();

        // Send AJAX request for updating user details
        $.ajax({
            url: '<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>',
            type: 'POST',
            data: {
                updateUserDetails: true,
                newFirstName: newFirstName,
                newLastName: newLastName,
                newAge: newAge,
                newBirthdate: newBirthdate,
            },
            dataType: 'json',
            success: function (response) {
                $('#updateDetailsModal').modal('hide');
                if (response.status === 'success') {
                    alert('User details updated successfully!');
                    // Optionally, you can update the displayed information on the page
                } else {
                    alert('Failed to update user details.');
                }
            },
            error: function (xhr, status, error) {
                console.error(error);
            }
        });
    }

    // Attach the function to the form's submit event for updating user details
    $('#updateDetailsForm').submit(function (event) {
        event.preventDefault();
        updateUserDetails();
    });

    // Function to update username and password using AJAX
    function updateCredentials() {
        var newUsername = $('#newUsername').val();
        var newPassword = $('#newPassword').val();

        // Send AJAX request for updating username and password
        $.ajax({
            url: '<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>',
            type: 'POST',
            data: {
                updateUserCredentials: true,
                newUsername: newUsername,
                newPassword: newPassword
            },
            dataType: 'json',
            success: function (response) {
                $('#updateCredentialsModal').modal('hide');
                if (response.status === 'success') {
                    alert('Username and password updated successfully!');
                    // Optionally, you can update the displayed information on the page
                } else {
                    alert('Failed to update username and password.');
                }
            },
            error: function (xhr, status, error) {
                console.error(error);
            }
        });
    }

    // Attach the function to the form's submit event for updating username and password
    $('#updateCredentialsForm').submit(function (event) {
        event.preventDefault();
        updateCredentials();
    });
</script>
</script>
</body>
</html>
