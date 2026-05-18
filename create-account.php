<?php
require_once "classes.php";

if($_POST) {
    $data = $_POST;
    $user = new User();
    $result = $user->createAccount($data);
    if($result) {
        header('location: /');
        exit;
    }
}
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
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
            width: 60%;
            position: absolute;
            top: 40%;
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
        .form-group input {
            width: 90%;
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
            <h2>Create Account</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div style="display: flex;flex-direction: row; gap: 20px">
                    <div style="width: 50%">
                        <div class="form-group">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <input type="text" placeholder="First name" name="first_name" value="" required><span class="text-danger">*</span>
                        </div>
                        <div class="form-group">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <input type="text" placeholder="Middle name" name="middle_name" value="" required><span class="text-danger">*</span>
                        </div>
                        <div class="form-group">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <input type="text" placeholder="Username" name="username" value="" required><span class="text-danger">*</span>
                        </div>
                        <div class="form-group">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <input type="text" placeholder="Address" name="address" value="">
                        </div>
                    </div>
                    <div style="width: 50%"> 
                        <div class="form-group">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <input type="text" placeholder="Last name" name="last_name" value="" required><span class="text-danger">*</span>
                        </div>
                        <div class="form-group">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <input type="email" placeholder="Email" name="email" value="" required><span class="text-danger">*</span>
                        </div>
                        <div class="form-group">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <input type="password" placeholder="Password" name="password" value="" required><span class="text-danger">*</span>
                        </div>
                        <div class="form-group">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <input type="number" placeholder="Contact Number" name="contact_no" value="">
                        </div>
                    </div>
                </div>
                <p>Already have an account? <a href="login.php">Login</a></p>
                <button type="submit" class="btn btn-primary">Create Account</button>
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
