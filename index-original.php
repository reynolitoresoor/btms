<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <title>BTCMS</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css\styles.css">

     
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a href="index.php" class="logo-brand navbar-brand"><img src="images/logo.png" alt="logo"
                    class="logo">BTCMS</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a href="#home" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="#complainth" class="nav-link">Instructions</a>
                    </li>

                    <li class="nav-item">
                        <a href="#instructions" class="nav-link">Instructions</a>
                    </li>


                    <li class="nav-item">
                        <a href="#about" class="nav-link">About Us</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="login.php">
                            Login
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <section id="home">
            <!-- Content -->
            <div class="container mt-5">
                <!-- Home Page Content -->
                <div class="row">
                    <div class="col-md-6">
                        <h1>Welcome To Baranggay Talay Complaint Management System</h1>
                        <p>Your Complaints is our Service.</p>
                    </div>
                    <div class="col-md-6">
                        <img src="images/image1.png" alt="Image" class="img-fluid">
                    </div>
                </div>
            </div>
            <br>
        <br>
        <br>
        <br>
        <br>
        
        </section>

        <section id="complainth">









        
        </section>
        
        <section id="instructions">
            <div class="container mt-5">
                <h1 class="inst_t">Instructions</h1>
                <div class="inst_r row">
                    <div class="inst_c col-md-8">
                        <h3 class="inst_h">Step 1:</h3>
                        <p class="inst_p">Create an account to file a complaint.</p>
                        <div class="col-md-9">
                            <img src="images/down.png" alt="Step 5 Image" class=" inst_i img-fluid">
                        </div>                    
                    </div>
                    <div class="inst_c col-md-8">
                        <h3 class="inst_h">Step 2:</h3>
                        <p class="inst_p">Login and navigate to the Dashboard. Click 'File Complaint'.</p>
                        <div class="col-md-9">
                            <img src="images/down.png" alt="Step 5 Image" class=" inst_i img-fluid">
                        </div>                  
                    </div>
                    <div class="inst_c col-md-8">
                        <h3 class="inst_h">Step 3:</h3>
                        <p class="inst_p">Fill out the required information to file a complaint.</p>
                        <div class="col-md-9">
                            <img src="images/down.png" alt="Step 5 Image" class=" inst_i img-fluid">
                        </div>                    
                    </div>
                    <div class="inst_c col-md-8">
                        <h3 class="inst_h">Step 4:</h3>
                        <p class="inst_p">Wait for your complaint to be approved.</p>
                        <div class="col-md-9">
                            <img src="images/down.png" alt="Step 5 Image" class=" inst_i img-fluid">
                        </div>                    
                    </div>
                    <div class="inst_c col-md-8">
                        <h3 class="inst_h">Step 5:</h3>
                        <p class="inst_p">Once approved, your complaint process is complete.</p>
                        <div class="col-md-9">
                        <!-- <img src="images/image.png" alt="Step 5 Image" class=" inst_i img-fluid"> -->
                    </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="about">
            <!-- About Us Page Content -->
            <div class="container mt-5">
                <h1>About Us</h1>
                <!-- About Us content goes here -->
                <div>
                    <div>
                        <h2>Welcome to Barangay Talay Complaint Management System!</h2>
                        <p class="about_c">At Barangay Talay, we are dedicated to fostering a safe and harmonious
                            community. Our Complaint Management System is designed to streamline the process of
                            addressing concerns and promoting effective communication among residents.</p>
                        <br>
                        <p class="about_c">Our platform empowers you to voice your concerns effortlessly, ensuring that
                            every issue is heard and resolved promptly. We are committed to transparency,
                            accountability, and creating a positive living environment for everyone in Barangay Talay.
                        </p>
                        <br>
                        <p class="about_c">Join us in building a stronger community where every voice matters. Barangay
                            Talay Complaint Management System – your gateway to a better, more connected neighborhood.
                        </p>
                    </div>
                </div>
            </div>
        </section>


    </main>
    <footer>
        <!-- Your footer content goes here -->
        <p>&copy; 2023 BTCMS. All Rights Reserved.</p>
    </footer>
    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
         $(document).ready(function () {
            $('a.nav-link').on('click', function (event) {
                if (this.hash !== "") {
                    event.preventDefault();

                    var hash = this.hash;

                    $('html, body').animate({
                        scrollTop: $(hash).offset().top
                    }, 800, function () {
                        window.location.hash = hash;
                    });
                }
            });

            // Add a scroll listener to show/hide the fixed navbar
            var navbar = $(".navbar");

            $(window).scroll(function () {
                var scroll = $(window).scrollTop();

                if (scroll >= 100) {
                    navbar.addClass("fixed-top");
                } else {
                    navbar.removeClass("fixed-top");
                }
            });
        });
    </script>
</body>

</html>