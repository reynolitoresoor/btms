<?php
require_once "db.php";
session_start();

function addUser($newUsername, $newPassword, $newUserType) {
    global $pdo;

    try {
        // Hash the password for security
        $newPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Insert the new user into the 'user' table
        $stmt = $pdo->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
        $stmt->execute([$newUsername, $newPassword]);

        // Get the user_id of the newly inserted user
        $user_id = $pdo->lastInsertId();

        // Insert the new user_type into the 'details' table
        $stmt = $pdo->prepare("INSERT INTO details (user_id, user_type) VALUES (?, ?)");
        $stmt->execute([$user_id, $newUserType]);

        return true; // Successfully added user
    } catch (PDOException $e) {
        return false; // Failed to add user
    }
    }
function deleteUser($userId) {
    global $pdo;

    try {
        // Delete from both 'user' and 'details' tables
        $stmtUser = $pdo->prepare("DELETE FROM user WHERE user_id = ?");
        $stmtDetails = $pdo->prepare("DELETE FROM details WHERE user_id = ?");
        
        $stmtUser->execute([$userId]);
        $stmtDetails->execute([$userId]);
        
        return true; // Successfully deleted user
    } catch (PDOException $e) {
        return false; // Failed to delete user
    }
}

// Function to update a user
function updateUser($userId, $newUsername, $newPassword, $newUserType) {
    global $pdo;

    try {
        // Update both 'user' and 'details' tables
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmtUser = $pdo->prepare("UPDATE user SET username = ?, password = ? WHERE user_id = ?");
        $stmtDetails = $pdo->prepare("UPDATE details SET user_type = ? WHERE user_id = ?");
        
        $stmtUser->execute([$newUsername, $hashedPassword, $userId]);
        $stmtDetails->execute([$newUserType, $userId]);
        
        return true; // Successfully updated user
    } catch (PDOException $e) {
        return false; // Failed to update user
    }
}

// Check if the user is authenticated as an admin
if (
    !isset($_SESSION['username']) || 
    ($_SESSION['username'] !== 'admin')
) {
    header("location: adlogin.php");
    exit();
}

$userid = $_SESSION['username'];

// Fetch user log data from the 'user' table
$stmt = $pdo->query("SELECT user.*, details.user_type FROM user 
LEFT JOIN details ON user.user_id = details.user_id");
$userLogData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if the form for adding a user is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["addUser"])) {
    $newUsername = $_POST["newUsername"];
    $newPassword = $_POST["newPassword"];
    $newUserType = $_POST["newUserType"];

    if (addUser($newUsername, $newPassword, $newUserType)) {
        // User added successfully, redirect to prevent form resubmission
        header("location: userlog.php");
        exit(); // Ensure no further code execution after redirect
    } else {
        // Failed to add user, you may redirect or display an error message
        echo '<script>alert("Failed to add user.");</script>';
    }
}

// Check if the action for deleting or updating a user is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])) {
    $action = $_POST["action"];
    $userId = $_POST["userId"];

    if ($action === "deleteUser") {
        if (deleteUser($userId)) {
            echo 'success';
        } else {
            echo 'error';
        }
    } elseif ($action === "updateUser") {
        $newUsername = $_POST["newUsernameUpdate"];
        $newPassword = $_POST["newPasswordUpdate"];
        $newUserType = $_POST["newUsertypeUpdate"];
        if (updateUser($userId, $newUsername, $newPassword, $newUserType)) {
            echo 'success';
        } else {
            echo 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Log - Admin</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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

</style>
</head>
<body>
<?php include "sidebar.php"?>
<div class="container mt-5">
    <h2>User Log - Admin</h2>
    <button class="btn btn-primary" data-toggle="modal" data-target="#addUserModal">Add User</button>

    <!-- User Log Table -->
    <table class="table mt-3">
        <thead>
        <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>User Type</th>
            <th>Date Created</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($userLogData as $logEntry): ?>
            <tr>
                <td><?= $logEntry['user_id']; ?></td>
                <td><?= $logEntry['username']; ?></td>
                <td><?= $logEntry['user_type']; ?></td>
                <td><?= $logEntry['date_created']; ?></td>
                <td>
                <button class="btn btn-danger" data-toggle="modal" data-target="#deleteUserModal"
                                    onclick="deleteUserConfirmation(<?= $logEntry['user_id']; ?>)">Delete
                            </button>
                            <button class="btn btn-warning" data-toggle="modal" data-target="#updateUserModal"
                                    onclick="updateUserConfirmation(<?= $logEntry['user_id']; ?>, '<?= $logEntry['username']; ?>',
                                    '<?= $logEntry['user_type']; ?>')">Update
                            </button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add User Modal -->
<div class="modal" id="addUserModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Add User</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <!-- Add your form for adding a user here -->
                <!-- Example: <form id="addUserForm"> ... </form> -->
                <form id="addUserForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group">
                        <label for="newUsername">Username:</label>
                        <input type="text" class="form-control" id="newUsername" name="newUsername" required>
                    </div>
                    <div class="form-group">
                        <label for="newPassword">Password:</label>
                        <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                    </div> 
                    <div class="form-group">
    <label for="newUserType">User Type:</label>
    <select class="form-control" id="newUserType" name="newUserType" required>
        <option value="Administrator">Administrator</option>
        <option value="Secretary">Secretary</option>
        <option value="Brgy. Captain">Brgy. Captain</option>
        <option value="Staff">Staff</option>
        <option value="Resident">Resident</option>
    </select>
</div>
                    
                    <button type="submit" name="addUser" class="btn btn-primary">Add User</button>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
           



        </div>
    </div>
</div><!-- Delete User Modal -->
<div class="modal" id="deleteUserModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Delete User</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <p>Are you sure you want to delete this user?</p>
                <form id="deleteUserForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <input type="hidden" id="userIdToDelete" name="userIdToDelete">
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>

        </div>
    </div>
</div>

<!-- Update User Modal -->
<div class="modal" id="updateUserModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Update User</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="updateUserForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <input type="hidden" id="userIdToUpdate" name="userIdToUpdate">
                    <div class="form-group">
                        <label for="newUsername">New Username:</label>
                        <input type="text" class="form-control" id="newUsernameUpdate" name="newUsernameUpdate" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="newPassword">New Password:</label>
                        <input type="password" class="form-control" id="newPasswordUpdate" name="newPasswordUpdate" required>
                    </div>

                    <div class="form-group">
                        <label for="newUsertype">New User Type:</label>
                        
    <select class="form-control" id="newUserType" name="newUserType" required>
        <option value="Administrator">Administrator</option>
        <option value="Secretary">Secretary</option>
        <option value="Brgy. Captain">Brgy. Captain</option>
        <option value="Staff">Staff</option>
        <option value="Resident">Resident</option>
    </select>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmUpdateBtn">Update</button>
            </div>

        </div>
    </div>
</div>
<!-- Include Bootstrap and jQuery JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Your custom JavaScript functions -->
    <script>
        var userIdToDelete;
        var userIdToUpdate;

        $('#confirmDeleteBtn').click(function () {
            // Implement logic to delete user
            $.ajax({
                type: 'POST',
                url: 'delete_user.php',
                data: { userId: userIdToDelete },
                success: function (response) {
                    if (response === 'success') {
                        // Optionally, you can update the UI here
                        location.reload(); // Reload the page or update the table
                    } else {
                        alert('Failed to delete user.');
                    }
                },
                error: function () {
                    alert('Error in AJAX request.');
                }
            });
            $('#deleteUserModal').modal('hide');
        });

        $('#confirmUpdateBtn').click(function () {
            // Implement logic to update user
            var newUsername = $('#newUsernameUpdate').val();
            var newPassword = $('#newPasswordUpdate').val();
            var newUserType = $('#newUserType').val();

            $.ajax({
                type: 'POST',
                url: 'update_user.php',
                data: {
                    userId: userIdToUpdate,
                    newUsername: newUsername,
                    newPassword: newPassword,
                    newUserType: newUserType
                },
                success: function (response) {
                    if (response === 'success') {
                        // Optionally, you can update the UI here
                        location.reload(); // Reload the page or update the table
                    } else {
                        alert('Failed to update user.');
                    }
                },
                error: function () {
                    alert('Error in AJAX request.');
                }
            });

            $('#updateUserModal').modal('hide');
        });
    </script>

</body>

</html>