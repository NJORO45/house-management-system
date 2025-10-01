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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
                <a href="home.php"><i class="fa fa-home " aria-hidden="true"></i>home</a>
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
                <a href="#"><i class="fa fa-book" aria-hidden="true"></i>Reports</a>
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
                <a href="#home"><i class="fa fa-sign-out" aria-hidden="true"></i>Logout</a>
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
    <div class="container-fluid d-flex justify-content-between mr-4">
        <h5 class="fs-6">Dashboard/Reports</h5>
    </div>
  
    <div class="container-fluid   py-2" style="z-index: 1000;">
    <div class="row justify-content-center">
        <div class="col-lg-3 col-sm-4 ">
            <label for="startDate" class="mb-2">From</label>
            <input id="startDate" class="form-control" type="date" />
        </div>
        <div class="col-lg-3 col-sm-4 ">
            <label for="endDate" class="mb-2">To</label>
            <input id="endDate" class="form-control " type="date" />
        </div>
            <!-- Filter Dropdown -->
        <div class="col-lg-3 col-sm-4 ">
            <label for="filterType" class="form-label">Filter By</label>
            <select id="filterType" class="form-select">
                <option value="">Select...</option>
                <option value="tenantspayments">Revenue</option>
                <option value="tenantsArrears">Arrears</option>
                <option value="tenantsMaintenance">Maintenance</option>
                <option value="tenantsComplaints">Complaints</option>
            </select>
        </div>
         <!-- Filter Dropdown -->
            <div class="col-lg-3 col-sm-4 mb-2">
            <label for="filterType" class="form-label">Filter By Location</label>
            <select id="filterTypeLocation" class="form-select">
                
            </select>
        </div>
        <div class="col-lg-3 col-sm-4 d-flex justify-content-center align-items-center mt-3">
           <!-- <div class="dropdown-container " style="margin-right: 5px;">
                <div class="dropdown-selected">Select <i class="fa fa-chevron-down" aria-hidden="true"></i></div>
                 <ul class="dropdown-list">
                    <li class="dropdown-item" data-value="revenue">Revenue</li>
                    <li class="dropdown-item" data-value="Arrears">Arrears</li>
                 </ul>
            </div>  -->
           <i id="downloadbtn" class="fa fa-download text-info" aria-hidden="true" style="cursor:pointer;"></i>
           <input id="searchbtn" class="ms-3 btn btn-sm btn-info" type="button" value="search"/>
        </div>
    </div>
</div>
    <div class="container-fluid">
        <p class="text-center">Records</p>
        <div class="table-responsive" >
            <div>
                <table class="table table-hover table-nowrap">
                    <thead class="table-light">
                      
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center">no data found</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


</body>
<script src="../js/main.js"></script>

<script src="../js/reports.js"></script>
</html>