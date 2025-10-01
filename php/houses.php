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
        <style>
            /* Container for dropdown */
.dropdown-container {
  width: 200px;
  position: relative;
  font-family: Arial, sans-serif;
}

/* The selected item display */
.dropdown-selected {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  background-color: #f9f9f9;
  cursor: pointer;
}
.dropdown-selected i{
    margin-left: 15px;
}
/* Dropdown list hidden by default */
.dropdown-list {
  list-style: none;
  padding: 0;
  margin: 0;
  border: 1px solid #ccc;
  border-radius: 4px;
  background-color: white;
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  display: none;
  z-index: 10;
  max-height: 150px;
  overflow-y: auto;
}

/* Dropdown items */
.dropdown-item {
  padding: 10px;
  color: #333;
  cursor: pointer;
}

/* Highlight the item on hover */
.dropdown-item:hover {
  background-color: #007bff;
  color: white;
}

/* When the dropdown is open, show the list */
.dropdown-container.open .dropdown-list {
  display: block;
}

        </style>
    </head>
<body>
    <div>
    <div class="ovelap  " style="position: fixed; z-index: 1200;"></div>
     <div class="leftsidebar "style="position: fixed; z-index: 1200;">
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
                <a href="#"><i class="fa fa-building" aria-hidden="true"></i>Houses</a>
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
</div>
<div id="alert-containerthis" class="container mt-3 text-end">
    <div class="alert alert-info alert-dismissible fade  " style="display: inline-block;  " role="alert">
        <strong> </strong> 
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
    <div class="navbar bg-light d-flex justify-content-between px-3" style="position: relative; z-index: 1000;">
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
        <h5 class="fs-6">Dashboard/Houses</h5>
       <i class="fa fa-plus-circle text-primary addTenants" aria-hidden="true" style="font-size: 25px;" data-bs-toggle="modal" data-bs-target="#addHouse"></i>
    </div>
    <div class="searchque" >
        <div class="selectdiv">
            <div class="holder"><div class="holdervalue">Location</div><i class="fa fa-chevron-down" aria-hidden="true"></i></div>
            <ul class="dropdownn" id="selectlocation">
               
            </ul>
        </div>

        <div class="selectdiv">
            <div class="holder"><div class="holdervalue">House</div><i class="fa fa-chevron-down" aria-hidden="true"></i></div>
            <ul class="dropdownn" id="selecthouses">
                
            </ul>
        </div>
        <div id="searchbtn">
        <i class="fa fa-search" aria-hidden="true"></i>
        </div>
    </div>
<div class="container-fluid">
    <p class="text-center">Houses records</p>
    <div class="table-responsive" >
        <div>
            <table class="table table-hover table-nowrap">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Added date</th>
                        <th scope="col" class="h9">hse</th>
                        <th scope="col">Location</th>
                        <th scope="col">Status </th>
                        <th scope="col">Action</th>
                        
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
    
<!--declare house vacant-->
<div class="modal fade " id="vacantDeclaration" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
           <p>Declare house number <span> 20c/uthiru</span> vacant</p>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="vacantSubmition"> vacant</button>
       </div>
    </div>
</div>
</div>

<!--house unde maintainance-->
<div class="modal fade " id="underMaintainance" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
           <p>Declare house number <span> 20c/uthiru</span> under maintainance</p>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="houseUndermaintainance"> under maintainance</button>
       </div>
    </div>
</div>
</div>
<!--remove house-->
<div class="modal fade " id="removeTenants" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
           <p>Remove house number <span> 20c/uthiru</span> </p>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="removeHouse"> Remove house</button>
       </div>
    </div>
</div>
</div>
<!-- add house-->
<div class="modal fade " id="addHouse" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add new house</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
       <div class="row">
            <div class="col-12">
            <div class="dropdown-container">
                <div class="dropdown-selected">Select an option<i class="fa fa-chevron-down" aria-hidden="true"></i></div>
                 <ul class="dropdown-list">
                    
                 </ul>
            </div>
            </div>
            <p id="locationError" class="text-danger"></p>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="housenumber" id="housenumber" placeholder="name@example.com" required>
                    <label for="email" class="form-label">House number</label>
                    <p id="houseError" class="text-danger"></p>
                </div>
            </div>
        </div>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="addHouses"> Add house</button>
       </div>
    </div>
</div>
</div>


</body>
<script src="../js/main.js"></script>
<script src="../js/house.js"></script>
</html>