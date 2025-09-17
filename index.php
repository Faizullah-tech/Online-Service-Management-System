<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSMS</title>
    <!--bootstrap css -->
<link rel="stylesheet" href="css/bootstrap.min.css">
<!--fontawesome css -->
<link rel="stylesheet" href="css/all.min.css">
<!--Google Font css -->
<link href="https://fonts.googleapis.com/css?family=Ubunt&display=swap" rel="stylesheet">
<!--custom css -->
<link rel="stylesheet" href="css/custom.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>
    <!-- start navigation -->
    <nav class="navbar navbar-expand-sm navbar-dark bg-danger pl-5 fixed-top">
        <a href="index.php" class="navbar-brand" style="margin-left: 30px">OSMS</a>
        <span class="navbar-text" style="padding-right:50px">Our aim is to facilitate services</span>
        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#mymenue">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mymenu">
            <ul class="navbar-nav pl-5" custom-nav >
                <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
                <li class="nav-item"><a href="#registration" class="nav-link">Registration</a></li>
                <li class="nav-item"><a href="Requester/RequesterLogin.php" class="nav-link">Login</a></li>
                <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
            </ul>
        </div>
    </nav>
    <!--navigation end tag -->
    <!-- start header jumbotron -->
    <header class="jumbotron back-image" style="background-image: url(images/banner1.jpeg)">
        <div class="myclass mainHeading">
            <h1 class="text-uppercase text-danger font-weight-bold">Welcome to OSMS</h1>
            <p class="font-italic" style="color:white;" >customer's happiness is our Aim</p>
            <a href="Requester/RequesterLogin.php" class="btn btn-success mr-4">Login</a>
            <a href="#registration" class="btn btn-danger mr-4">Sign Up</a>
        </div>
    </header>
    <!--End header jumbotron-->

    <!--start introduction section-->
    <div class="container">
        <div class="jumbotron">
            <h3 class="text-center mt-4">OSMS Services</h3>
            <p>OSMS is pakistan leading chain of multi-brand electronics and electrical services
                workshop offering wide array of services. We focous on enhancing your eyes experience
                by offering world class electronic epplianecs maintenance services.Our sole mission is to
                "provide electronic appliances services to keep the device fit and healthy and customer
                happy and smilling" With will equiped Electronic Appliances services center and fully trained 
                mechanics we provide quality services with excellent packages that are designed to offer you 
                great savings.Our state of art workshop are conventionall located in many cities across the 
                country.Now you can book your services online by doing registration. 
            </p>
        </div>
    </div>
<!--End introduction Section-->

            <!--Start Services Section-->
    <div class="container text-center border-bottom" id="services">
        <h2>Our Services</h2>   
        <div class="row mt-4">
            <div class="col-sm-4 mb-4">
                <a href="#"><i class="fas fa-sliders-h fa-8x text-primary"></i></a>
                <h4 class="mt-4">Preventive Maintenance</h4>
            </div>
            <div class="col-sm-4 mb-4">
                <a href="#"><i class="fas fa-tv fa-8x text-success"></i></a>
                <h4 class="mt-4">Electronic Appliances</h4>
            </div>
            <div class="col-sm-4 mb-4">
                <a href="#"><i class="fas fa-cogs fa-8x text-info"></i></a>
                <h4 class="mt-4">Fault Repair</h4>
            </div>      
        </div>
    </div>
    <!--End service Section-->

    <!--Start Registration Form-->
<?php include('UserRegistration.php') ?>
    <!--End Registration Form Container-->
    <!--start happy customer-->
    <div class="jumbotron bg-danger">
        <div class="container">
            <h2 class="text-center text-white">Happy Customers</h2>
            <div class="row mt-5" style="justify-content: space-around">
                <div class="col-lg-3 col-sm-6"><!--start first column-->
                    <div class="card shadow-lg mb-2">
                        <div class="card-body text-center">
                        <img src="images/faiz.jpg" class="img-fluid" style="
                        width:250px; height:200px; border-radius: 100px;">
                        <h4>Faiz ullah</h4>
                        <p> The website developer Faiz ullah 
                        </p>
                        </div>
                    </div>
                </div><!--End  first column-->

                <!--start second column-->
                <div class="col-lg-3 col-sm-6">
                    <div class="card shadow-lg mb-2">
                        <div class="card-body text-center">
                        <img src="images/faiz.jpg" class="img-fluid" style="
                        width:250px; height:200px; border-radius: 100px;">
                        <h4>Faiz ullah</h4>
                        <p>The website developer Faiz ullah
                        </p>
                        </div>
                    </div>
                </div><!--End second column-->

                <!--start third column-->
                <div class="col-lg-3 col-sm-6">
                    <div class="card shadow-lg mb-2">
                        <div class="card-body text-center">
                        <img src="images/faiz.jpg" class="img-fluid" style="
                        width:250px; height:200px; border-radius: 100px;">
                        <h4>Faiz ullah</h4>
                        <p>The website developer Faiz ullah
                        </p>
                        </div>
                    </div>
                </div><!--End third column-->
            </div>
        </div>
    </div>
    <!--start contact us-->
    <div class="container" id="contact">
        <h2 class="text-center mb-4"> Contact Us</h2>
        <div class="row">
            <!--Start first column of contact-->
            <?php include('contactform.php') ?>
            <!--End first column of contact-->
            <div class="col-md-4 text-center">
                <!--start second column of contact-->
                <b>Headquarter</b><br>
                OSMS pvt ltd,<br>
                Tehsil and district <br>
                peshawar, pakistan <br>
                phone: 0314-9126249 <br>
                <a href="#" target="_blank">www.osms.com</a>
                <br><br>
                <strong>Branch</strong><br>
                OSMS pvt ltd,<br>
                Tehsil and district <br>
                charsada, pakistan <br>
                phone: 0314-9126249 <br>
                <a href="#" target="_blank">www.osms.com</a>
            </div>
            <!--End second column of contact-->
        </div>
    </div>
    <!--End contact us-->

    <!--Start footer-->
    <footer class="container-fluid bg-dark mt-5 text-white">
        <div class="row py-3">
            <div class="container">
                <div class="row">

                    <div class="col-md-6">
                        <!--start first column of footer-->
                        <span class="pr-2">follow us:</span>
                        <a href="#" target="_blank" class="pr-2 fi-color">
                            <i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank" class="pr=2 fi-color">
                            <i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank" class="pr-2- fi-color">
                            <i class="fab fa-youtube"></i></a>
                        <a href="#" target="_blank" class="pr-2 fi-color">
                            <i class="fab fa-google-plus-g"></i></a>
                        <a href="#" target="_blank" class="pr-2 fi-color">
                            <i class="fab fa-rss"></i> </a>
                    </div>
                <!--End first column of footer-->
                    <div class="col-md-6 text-right">
                        <!--start second column of footer-->
                        <small>designed by Faizullah &copy; 2021</small>
                        <small class="ml-2"><a href="Admin/login.php">Admin Login</a></small>
                    </div>
                </div>
            </div>
            <!--End second column footer-->
        </div>
    </footer>

    <!-- java script code -->
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/all.min.js"></script>
</body>
</html>