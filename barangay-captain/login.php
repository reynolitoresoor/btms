<?php
session_start();

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if the username or password is empty
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $error = "Username and password are required";
    } else {
        $username = $_POST['username'];
        $password = $_POST['password'];

        try {
            // Use prepared statement to fetch user information from the database
            $stmt = $pdo->prepare("SELECT user_id, username, password FROM user WHERE username = ?");
            $stmt->execute([$username]);

            // Check if a user with the given username exists
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                // Verify the password using password_verify for hashed passwords
                if (password_verify($password, $user['password'])) {
                    // If the credentials are correct, create a new session for the user
                    session_regenerate_id();
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $username;

                    header("location: dashboard.php");
                    exit(); // Ensure no further code execution after redirect
                } else {
                    $error = "Incorrect password";
                }
            } else {
                $error = "User not found";
            }
        } catch (PDOException $e) {
            // Handle database connection or query errors
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../css/style_l.css">
</head>

<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a href="index.php" class="logo-brand navbar-brand">
           BTCMS</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a href="..\..\index.php" class="nav-link">Home</a>
                </li>
                
            </ul>
        </div>
    </nav>
</header>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-container">
                    <h2 class="text-center mb-4">Login</h2>
                    <form id="loginForm" method="post">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" name="username" id="username" class="form-control" placeholder="Enter Username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block" name="login">Login</button>
                        </div>
                        <div>
                            <p>Don't have any Account? <a href="register.php">Sign Up Now</a></p>
                        </div>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <!-- Your footer content goes here -->
        <p>&copy; 2023 BTCMS. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS and your custom script -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
</body>


</html>