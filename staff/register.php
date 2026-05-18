<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = ucfirst(trim($_POST['firstname']));
    $lastname = ucfirst(trim($_POST['lastname']));
    $age = intval(trim($_POST['age']));
    $dob = trim($_POST['dob']);
    $purok = intval(trim($_POST['purok']));
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $verifypassword = trim($_POST['verifypassword']);

    // Server-side validation
    if (empty($firstname) || empty($lastname) || empty($age) || empty($dob) || empty($purok) || empty($username) || empty($password) || $password !== $verifypassword) {
        showError("Please fill in all fields correctly");
    }

    // Additional validation and sanitation if needed

    $conn->begin_transaction();

    try {
        // Check if username is unique before inserting
        $check_username_query = "SELECT COUNT(*) FROM `user` WHERE `username` = ?";
        $stmt_check_username = $conn->prepare($check_username_query);
        $stmt_check_username->bind_param("s", $username);
        $stmt_check_username->execute();
        $stmt_check_username->bind_result($username_count);
        $stmt_check_username->fetch();
        $stmt_check_username->close();

        if ($username_count > 0) {
            throw new Exception("Username already exists");
        }

        // Insert details into 'details' table
        $q_details = "INSERT INTO details(`firstname`, `lastname`, `age`, `birthdate`, `purok`, `user_type`) VALUES (?, ?, ?, ?, ?, 'Resident')";
        $stmt_details = $conn->prepare($q_details);
        $stmt_details->bind_param("ssiss", $firstname, $lastname, $age, $dob, $purok);
        $stmt_details->execute();
        if ($stmt_details->affected_rows == 0) {
            throw new Exception("Insert failed: " . $conn->error);
        }

        $user_id = $stmt_details->insert_id;

        // Insert data into 'user' table using the generated user_id
        $q_users = "INSERT INTO  user (`user_id`, `username`, `password`) VALUES (?, ?, ?)";
        $stmt_users = $conn->prepare($q_users);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt_users->bind_param("iss", $user_id, $username, $hashed_password);
        $stmt_users->execute();
        if ($stmt_users->affected_rows == 0) {
            throw new Exception("Insert failed: " . $conn->error);
        }

        $conn->commit();

        echo "<script> alert('Register Successful')</script>";
        $_SESSION['user_id'] = $user_id;
        header("Location: login.php");
        exit();
    } catch (Exception $e) {
        // Rollback the transaction
        $conn->rollback();
        showError("Something went wrong: " . $e->getMessage());
    }
}

function showError($message)
{
    echo "<script> alert('$message')</script>";
    echo "<script> window.location = 'register.php'</script>";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <title>Sign In</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="..\..\css\style_s.css">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a href="index.php" class="logo-brand navbar-brand"><img src="..\..\images/logo.png" alt="logo" class="logo">BTCMS</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a href="login.php" class="nav-link">Back to Login</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="form-container">
                        <h2 class="text-center mb-4">Sign Up</h2>
                        <form method="POST"  method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"form>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="firstName">First Name</label>
                                    <input type="text" id="firstName" class="form-control" placeholder="Enter First Name" name="firstname" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="lastName">Last Name</label>
                                    <input type="text" id="lastName" class="form-control" placeholder="Enter Last Name" name="lastname" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="dob">Date of Birth</label>
                                    <input type="text" id="dob" class="form-control" name="dob" required onchange="calculateAge()">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="age">Age</label>
                                    <input type="number" id="age" class="form-control" placeholder="Enter Age" name="age" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="purok">Purok</label>
                                    <select id="purok" class="form-control" name="purok" required>
                                        <option value="">Select Purok</option>
                                        <?php
                                        // Array to map Arabic numerals to Roman numerals
                                        $romanNumerals = [
                                            1 => 'I',
                                            2 => 'II',
                                            3 => 'III',
                                            4 => 'IV',
                                            5 => 'V',
                                            6 => 'VI',
                                            7 => 'VII',
                                            8 => 'VIII',
                                            9 => 'IX',
                                            10 => 'X'
                                        ];

                                        // Loop to generate options
                                        for ($i = 1; $i <= 10; $i++) {
                                            $romanNumeral = $romanNumerals[$i];
                                            echo "<option value='$i'>$romanNumeral</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="username">Username</label>
                                    <input type="text" id="username" class="form-control" placeholder="Enter Username" name="username" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="password">Password</label>
                                    <input type="password" id="password" class="form-control" placeholder="Enter Password" name="password" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="password">Verify Password</label>
                                    <input type="password" id="password" class="form-control" placeholder="Verify Password" name="verifypassword" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-12 text-center">
                                    <button type="submit" class="btn btn-primary" name="sign">Submit</button>
                                </div>
                                <p>Have already an account? <a href="login.php">Login Now</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <!-- Your footer content goes here -->
        <p>&copy; 2023 BTCMS. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS and your custom script -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Password matching validation
        /*$('form').submit(function (event) {
            event.preventDefault();
            var password = $('#password').val();
            var verifyPassword = $('#verifyPassword').val();

            if (password === verifyPassword) {
                // Passwords match, proceed with form submission
                // Replace this with your form submission logic
                alert('Registered successfully!');
                // Uncomment line below to actually submit the form
                $(this).off('submit').submit();
            } else {
                // Passwords do not match, show error message
                $('#passwordMatch').removeClass('d-none');
            }
        });*/

        // Calculate age based on date of birth
        function calculateAge() {
            var dob = document.getElementById('dob').value;
            var today = new Date();
            var birthDate = new Date(dob);
            var age = today.getFullYear() - birthDate.getFullYear();

            // Adjust age if birthday hasn't occurred yet this year
            if (today.getMonth() < birthDate.getMonth() || (today.getMonth() === birthDate.getMonth() && today.getDate() < birthDate.getDate())) {
                age--;
            }

            // Set the calculated age in the age input field
            document.getElementById('age').value = age;
        }
    </script>
</body>

</html>