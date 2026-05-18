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
                if ($password === $user['password']) {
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background: url() no-repeat;
            background-size: cover;
        }
        .login-box {
            width: 280px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #191970;
        }
        .login-box h2 {
            font-size: 40px;
            border-bottom: 4px solid #191970;
            margin-bottom: 50px;
            padding: 13px;
            text-align: center;
        }
        .form-group {
            overflow: hidden;
            font-size: 20px;
            padding: 8px 0;
            margin: 8px 0;
            border-bottom: 1px solid #191970;
        }
        .fa {
            width: 20px;
            float: left;
            text-align: center;
        }
        .form-group input {
            border: none;
            outline: none;
            background: none;
            font-size: 18px;
            float: left;
            margin: 0 10px;
        }
        .btn-primary {
            width: 100%;
            padding: 8px;
            color: #ffffff;
            background: none #191970;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            margin: 12px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>Admin Login</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <input type="text" placeholder="Username" name="username" value="">
                </div>
                <div class="form-group">
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    <input type="password" placeholder="Password" name="password" value="">
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            <?php
            if (isset($error)) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
