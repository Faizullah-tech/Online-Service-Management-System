<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--Bootstrap css-->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <!--Font Awesome css-->
    <link rel="stylesheet" href="../css/all.min.css">
    <!--Custom css-->
    <link rel="stylesheet" href="../css/custom.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <title><?php echo TITLE ?></title>
</head>
<body>
    <!--Top Navbar-->
    <nav class="navbar navbar-dark fixed-top bg-danger 
    flex-md-nowrap p-0 shadow"><a class="navbar-brand col-sm-3 
    col-md-2 mr-0" href="RequesterProfile.php">OSMS</a></nav>
    <!--Start container-->
    <div class="container-fluid" style="margin-top: 40px;">
        <div class="row"><!--Start row-->
            <!-- Start Side bar Ist column--> 
            <nav class="col-sm-2 b-light sidebar py-5 d-print-none">
              <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                        <a class="nav-link <?php if(PAGE == 'RequesterProfile'
                        ){echo 'active';} ?>" href="RequesterProfile.php">
                            <i class="fas fa-user"></i>Profile</a>
                        </li>

                        <li class="nav-item">
                        <a href="SubmitRequest.php" class="nav-link <?php if(PAGE == 'SubmitRequest'
                        ){echo 'active';} ?>">
                        <i class="fab fa-accessible-icon"></i>Submit Request</a>
                        </li>

                        <li class="nav-item">
                        <a href="CheckStatus.php" class="nav-link <?php if(PAGE == 'CheckStatus'
                        ){echo 'active';} ?>">
                        <i class="fas fa-align center"></i>Service Status</a>
                        </li>

                        <li class="nav-item">
                        <a href="RequesterChangepass.php" class="nav-link <?php if(PAGE == 'RequesterChangepass'
                        ){echo 'active';} ?>">
                        <i class="fas fa-key"></i>Change Password</a>
                        </li>

                        <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>Logout</a>
                        </li>
                    </ul> 
                </div>       
            </nav>
            <!-- End Side bar Ist column-->
            
        