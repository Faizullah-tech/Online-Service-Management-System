<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo TITLE ?></title>
    <!--Bootstrap css-->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <!--Font Awesome css-->
    <link rel="stylesheet" href="../css/all.min.css">
    <!--Custom css-->
    <link rel="stylesheet" href="../css/custom.css">
</head>
<body>
   <!--Top Navbar-->
   <nav class="navbar navbar-dark fixed-top bg-danger 
    flex-md-nowrap p-0 shadow"><a class="navbar-brand col-sm-3 
    col-md-2 mr-0" href="dashboard.php">OSMS</a></nav> 
    <!--Start container-->
    <div class="container-fluid" style="margin-top: 40px;">
        <div class="row"><!--Start row-->
            <!-- Start Side bar Ist column--> 
            <nav class="col-sm-2 b-light sidebar py-5 d-print-none">
              <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                        <a class="nav-link <?php if(PAGE == 'dashboard'
                        ){echo 'active';} ?>" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                        </li>

                        <li class="nav-item">
                        <a class="nav-link <?php if(PAGE == 'work'
                        ){echo 'active';} ?>" href="work.php">
                        <i class="fab fa-accessible-icon"></i>Work Order</a>
                        </li>

                        <li class="nav-item">
                        <a href="request.php" class="nav-link <?php if(PAGE == 'request'
                        ){echo 'active';} ?>">
                        <i class="fas fa-align center"></i>Requests</a>
                        </li>
                        <li class="nav-item">
                        <a href="assets.php" class="nav-link <?php if(PAGE == 'assets'
                        ){echo 'active';} ?>">
                        <i class="fas fa-database"></i>Assets</a>
                        </li>
                        <li class="nav-item">
                        <a href="technician.php" class="nav-link <?php if(PAGE == 'technician'
                        ){echo 'active';} ?>">
                        <i class="fab fa-teamspeak"></i>Technician</a>
                        </li>
                        <li class="nav-item">
                        <a href="requester.php" class="nav-link <?php if(PAGE == 'requester'
                        ){echo 'active';} ?>">
                        <i class="fas fa-user"></i>Requester</a>
                        </li>
                        <li class="nav-item">
                        <a href="soldproductreport.php" class="nav-link <?php if(PAGE == 'sellreport'
                        ){echo 'active';} ?>">
                        <i class="fas fa-table"></i>Sell Report</a>
                        </li>
                        <li class="nav-item">
                        <a href="workreport.php" class="nav-link <?php if(PAGE == 'workreport'
                        ){echo 'active';} ?>">
                        <i class="fas fa-table"></i>Work Report</a>
                        </li>

                        <li class="nav-item">
                        <a href="changepass.php" class="nav-link <?php if(PAGE == 'changepass'
                        ){echo 'active';} ?>">
                        <i class="fas fa-key"></i>Change Password</a>
                        </li>

                        <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>Logout</a>
                        </li>
                    </ul> 
                </div>       
            </nav><!-- End Side bar Ist column-->