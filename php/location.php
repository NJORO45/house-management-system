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
                <a href="houses.php"><i class="fa fa-building" aria-hidden="true"></i>Houses</a>
            </li>
            <li>
                <a href="payments.php"><i class="fa fa-money" aria-hidden="true"></i>Payments</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-map-marker" aria-hidden="true"></i>Location</a>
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
    
<div id="alert-container" class=""  style="position: fixed; top: 0; right: 0; z-index: 2000;">
    <div class="alert alert-info alert-dismissible fade  "  role="alert">
        <strong id="message"> this</strong> 
        <button type="button" class="btn-close no-focus-border"  id="Close"></button>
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
    <h5 class="fs-6">Dashboard/location</h5>
    <!-- <i class="fa fa-plus-circle text-primary addTenants" aria-hidden="true" style="font-size: 25px;" data-bs-toggle="modal" data-bs-target="#addTenants"></i>-->
</div>

    
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="form-group">
                        <label>location</label>
                        <input id="locationValue" class="form-control"/>
                        <p class="text-danger" id="locationerror"></p>
                    </div>
                    <div class="form-group mt-3 text-center">
                        <button class="btn btn-sm btn-info" id="addnewlocation">Add new locatiion</button>
                    </div>
                   <!-- <div class="card border  border-none ">
                        <div class="card-body">
                            <h2 class="fs-6 fw-normal text-center text-secondary mb-4">Sign in to your account</h2>
                            <form>
                                <div class="row overflow-hidden">
                                    <div class="col-12">
                                        <div class="form-floating mt-1 mb-3">
                                          <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                                          <label for="email" class="form-label">Email</label>
                                          <p></p>
                                        </div>
                                      </div>
                                      <div class="col-12">
                                        <div class="form-floating mb-3">
                                          <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                                          <label for="email" class="form-label">Email</label>
                                        </div>
                                      </div>
                                      <div class="col-12">
                                        <a href="" class="text-decoration-none">Forgot password</a>
                                      </div>
                                      <div class="col-12 text-center">
                                       <div >
                                        <button class="btn btn-md btn-success" id="btn" >login</button>
                                       </div>
                                      </div>
                                </div>
                            </form>
                        </div>
                    </div>-->
                </div>
            </div>
        </div>
        <div class="container-fluid">
        <p class="text-center">Houses location</p>
        <div class="table-responsive" >
            <div>
                <table class="table table-hover table-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Added date</th>
                            <th scope="col">Location</th>
                            <th scope="col">Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    



<!--remove tenant information-->
<div class="modal fade " id="removeLocation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Remove location</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
         <p>Location will be removed from the records</p>
         <p class="text-danger">Are you sure you want to proceed</p>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info"> Remove</button>
       </div>
    </div>
</div>
</div>

<div class="modal fade " id="editLocation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit location</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
       <div class="row">
            <div class="col-12">
                
                <div class="form-floating mt-1 mb-3">
                    <input id="unidmodal" value="" hidden/>
                    <input type="email" class="form-control" name="oldLocation" id="oldLocation" placeholder="name@example.com" value="" readonly>
                    <label for="email" class="form-label">Old location</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="newLocation" id="newLocation" placeholder="name@example.com" required>
                    <label for="email" class="form-label">New location</label>
                    <p class="text-danger" id="p"></p>
                </div>
            </div>
           
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="saveChanges"> Save changes</button>
       </div>
    </div>
</div>
</div>
</div>
</div>

</body>
<script src="../js/main.js"></script>
<script src="../js/location.js"></script>
</html>