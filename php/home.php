<?php
include("db_con.php");
include("functions.php");
$user_data = check_login($con);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../bootstrap5.2.3/css/bootstrap.min.css"/>
        <link rel="stylesheet" href="../style.css"/>
        <script src="https://use.fontawesome.com/2c1d531397.js"></script>
        <script src="../jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <!-- Bootstrap 5 JS (Popper is already included in Bootstrap 5 bundle) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <title></title>
    </head>
<body>
    <div class="ovelap "></div>
     <div class="leftsidebar ">
        <div class="leftsidebar-header">
            <h2 class="">Rental.m.system</h2> 
            <i class="fa fa-times" aria-hidden="true"></i>
        </div>
        <ul class="list-unstyled components">
            <li>
                <a href="#home"><i class="fa fa-home " aria-hidden="true"></i>home</a>
            </li>
            <li>
                <a href="tenants.php"><i class="fa fa-users" ></i>Tenants</a>
            </li>
            <li>
                <a href="houses.php"><i class="fa fa-building" aria-hidden="true"></i>Houses</a>
            </li>
            <li>
                <a href="payments.php"><i class="fa fa-money" aria-hidden="true"></i>Payments</a>
            </li>
            <li>
                <a href="location.php"><i class="fa fa-map-marker" aria-hidden="true"></i>Location</a>
            </li>
            <li>
                <a href="reports.php"><i class="fa fa-book" aria-hidden="true"></i>Reports</a>
            </li>
            <li>
                <a href="shafffle.php"><i class="fa fa-retweet" aria-hidden="true"></i>Shaffle</a>
            </li>
            <li>
                <a href="paymentApprovals.php"><i class="fa fa-check-circle" aria-hidden="true"></i>Approvals</a>
            </li>
            <li>
                <a href="tariffs.php"><i class="fa fa-suitcase" aria-hidden="true"></i>Tarrifs</a>
            </li>
            <li>
                <a href="complaints.php"><i class="fa fa-hourglass-start" aria-hidden="true"></i>Complaints</a>
            </li>
            <li>
                <a href="maintainancerequest.php"><i class="fa fa-wrench" aria-hidden="true"></i>maintainance request</a>
            </li>
            <li>
                <a href="staff.php"><i class="fa fa-male" aria-hidden="true"></i>Staff</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-clock-o" aria-hidden="true"></i>logs</a>
            </li>
            <li id="logout">
                <a href="#logout"><i class="fa fa-sign-out" aria-hidden="true"></i>Logout</a>
            </li>
            <li>
                
            </li>
        </ul>
        
     </div>
     <div id="alert-containerthis" class="container mt-3 text-end">
            <div class="alert alert-info alert-dismissible fade  " style="display: inline-block;  " role="alert">
                <strong> </strong> 
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
    </div>
    <div class="navbar bg-light d-flex justify-content-between px-3">
        <div class="hamburger"><i class="fa fa-bars"></i></div>
        <div class="navbar bg-light d-flex justify-content-center">
            <ul class="nav align-items-center">
                <li class="nav-item">Welcome back, <?php  echo $user_data['rank'];?></li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#home" id="dropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-user"></i>
                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end w-auto" aria-labelledby="dropdownMenuLink">
                        <li><a class="dropdown-item w-auto" href="accountsettings.php">Account</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="container-fluid">
        <h5 class="fs-6">Dashboard/home</h5>
    </div>
    <div class="container-fluid">
        <div class="row ">
            <div class="col-6 col-sm-6 col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                <div class="card bg-primary mb-3">
                    <div class="card-body">
                        <div class="card-container d-flex flex-row  align-items-center">
                            <i class="fa fa-building-o display-1 " aria-hidden="true"></i>
                            <div class="d-flex flex-column">
                                <span class="smallTt">Total houses</span>
                                <span class="d-flex justify-content-center text-light fs-3" id="totalHses">NA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                <div class="card bg-info">
                    <div class="card-body">
                        <div class="card-container d-flex flex-row  align-items-center">
                            <i class="fa fa-building-o display-1 " aria-hidden="true"></i>
                            <div class="d-flex flex-column">
                                <span class="smallTt">Occupied houses</span>
                                <span class="d-flex justify-content-center text-dark fs-3" id="occupiedHse">NA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                <div class="card bg-warning">
                    <div class="card-body">
                        <div class="card-container d-flex flex-row  align-items-center">
                            <i class="fa fa-building-o display-1 " aria-hidden="true"></i>
                            <div class="d-flex flex-column">
                                <span class="smallTt">Vacant houses</span>
                                <span class="d-flex justify-content-center text-dark fs-3" id="vacantHse">NA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                <div class="card ">
                    <div class="card-body">
                        <div class="card-container d-flex flex-row  align-items-center">
                            <i class="fa fa-building-o display-1 " aria-hidden="true"></i>
                            <div class="d-flex flex-column">
                                <span class="smallTt">under maintainance</span>
                                <span class="d-flex justify-content-center text-dark fs-3" id="underMaintainance">NA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <p class="text-center">Recent transactions</p>
        <div class="table-responsive" >
            <div>
                <table class="table table-hover table-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">date</th>
                            <th scope="col" class="h9">Merchant code</th>
                            <th scope="col">first name</th>
                            <th scope="col">last name</th>
                            <th scope="col">amount</th>
                            <th scope="col">house number</th>
                            <th scope="col">status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>12/10/2024</td>
                            <td>ERUDNTKOS</td>
                            <td>Samuel</td>
                            <td>Njoroge</td>
                            <td>1000</td>
                            <td>hse8/location</td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--
  
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-6 col-md-6 ">
                <div class="card">
                    <div class="card-body">
                        <h1>this cont</h1>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1>this cont</h1>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1>this cont</h1>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1>this cont</h1>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1>this cont</h1>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1>this cont</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
      -->
</body>
<script src="../js/main.js"></script>
<script src="../js/home.js"></script>
</html>