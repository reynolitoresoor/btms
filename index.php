<?php
session_start();
require_once "classes.php";

if($_POST) {
    $data = $_POST;
    $user = new User();
    $result = $user->login($data);
    $user_type = 0;
    if($result->num_rows > 0) {
        foreach($result as $data) {
            $_SESSION['user_data'] = $data;
            $user_type = $data['type'];
        }
        
        if($user_type == 1) {
            header('location: admin/dashboard.php');
            exit;
        } else if($user_type == 2) {
            header('location: barangay-captain/dashboard.php');
            exit;
        } else if($user_type == 3) {
            header('location: barangay-councilor/dashboard.php');
            exit;
        } else if($user_type == 4) {
            header('location: barangay-secretary/dashboard.php');
            exit;
        } else if($user_type == 5) {
            header('location: barangay-police/dashboard.php');
            exit;
        } else if($user_type == 6) {
            header('location: resident/dashboard.php');
            exit;
        } else {
            header('location: staff/dashboard.php');
            exit;
        }
    } else {
        header('location: ?login=error');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
            width: 30%;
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
            <div style="text-align: center;">
                <img src="images/logo.png" width="200px">
            </div>
            <h2>Login</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <?php if(isset($_GET['login']) && $_GET['login'] == 'error'): ?>
                <p class="text-danger">Invalid username or password.</p>
                <?php endif; ?>
                <div class="form-group">
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <input type="text" placeholder="Username" name="username" value="">
                </div>
                <div class="form-group">
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    <input type="password" placeholder="Password" name="password" value="">
                </div>
                <p>Don't have an account? <a href="create-account.php">Create Account</a></p>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            <?php
            if (isset($error)) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
            ?>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
