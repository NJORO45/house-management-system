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
                <a href="#"><i class="fa fa-male" aria-hidden="true"></i>Staff</a>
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
        <h5 class="fs-6">Dashboard/staff</h5>
        <i class="fa fa-plus-circle text-primary addTenants" aria-hidden="true" style="font-size: 25px;" data-bs-toggle="modal" data-bs-target="#addstaff"></i>
    </div>
    
<div class="container-fluid">
    <div class="table-responsive">
        <table class="table table-hover table-nowrap">
            <thead class="table-light">
                <tr>
                <th>Date added</th>
                    <th>First name</th>
                    <th>Last name</th>
                    <th>ranking</th>
                    <th>Email</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>
    </div>
</div>
    

<!-- edit tenant information-->
<div class="modal fade " id="editstaff" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add new staff</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
       <div class="row">
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="text" class="form-control" name="" id="editFname" placeholder="name@example.com" required>
                    <label for="" class="form-label">First name</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="text" class="form-control" name="" id="editLname" placeholder="name@example.com" required>
                    <label for="" class="form-label">Last name</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="number" class="form-control" name="" id="editTel" placeholder="name@example.com" required>
                    <label for="" class="form-label">Tel</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="editEmail" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Email</label>
                    <p></p>
                </div>
            </div>
            
        
        </div>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="editStaffBtn"> edit info</button>
       </div>
    </div>
</div>
</div>
<!-- add tenant information-->
<div class="modal fade " id="addstaff" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add new staff</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
       <div class="row">
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="name" class="form-control" name="" id="Fname" placeholder="" required>
                    <label for="name" class="form-label">First name</label>
                    <p class="fAlert"></p>
                </div>
            </div>
            <div class="col-12 d-flex">
               <div class="form-check">
                <input id="adminRadio" value="admin" type="radio"/>
                <label>Admin</label>
               </div>
               <div class="form-check">
                <input id="staffRadio" value="staff" type="radio" />
                <label>Staff</label>
               </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="name" class="form-control" name="name" id="Lname" placeholder="" required>
                    <label for="name" class="form-label">Last name</label>
                    <p class="lAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="tel" class="form-control" name="" id="tel" placeholder="" required>
                    <label for="" class="form-label">Tel</label>
                    <p class="phoneAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="Email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Email</label>
                    <p class="emailAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="" class="form-control" name="" id="password" placeholder="" required>
                    <label for="" class="form-label">Password</label>
                    <p class="passwordAlert"></p>
                </div>
            </div>
        
        </div>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="addstafftologin"> Add staff</button>
       </div>
    </div>
</div>
</div>
<!--remove tenant information-->
<div class="modal fade " id="staffRemove" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
         <p><span id="firstName"></span> <span id="lastName"></span> will be removed from the list of staff</p>
         <p class="text-danger">Are you sure you want to proceed</p>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="removeStaffBtn"> Remove</button>
       </div>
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
<script src="../js/staff.js"></script>
</html>