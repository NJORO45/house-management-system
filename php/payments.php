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
                <a href="#"><i class="fa fa-money" aria-hidden="true"></i>Payments</a>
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
        <h5 class="fs-6">Dashboard/Payments</h5>
        <i class="fa fa-refresh text-primary addTenants" aria-hidden="true" style="font-size: 25px;" id="refreshbtn"></i>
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
        <p class="text-center">Payments records</p>
        <div class="table-responsive" >
            <div>
                <table class="table table-hover table-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Date entered</th>
                            <th scope="col" class="h9">hse</th>
                            <th scope="col" class="h9">location</th>
                            <th scope="col">Tenant name</th>
                            <th scope="col">Deposite</th>
                            <th scope="col">First month</th>
                            <th scope="col">Balance</th>
                            <th scope="col">Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<!--add tenants-->
<div class="modal fade " id="addTenants" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
        <div class="row">
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">First name</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Last name</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Tel</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Email</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">House number</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">national id</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Contract</label>
                    <p></p>
                </div>
            </div>
        </div>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info"> Add tenant</button>
       </div>
    </div>
</div>
</div>
<!--statement-->
<div class="modal fade " id="statement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">statement</h5>
        <button class="btn btn-sm btn-info">export</button>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
        <p>Recent transactions</p>
        <hr>
        <div class="table table-responsive">
            <table class="table table-hover table-nowrap">
                <thead>
                    <tr>
                        <th>payment date</th>
                        <th>amount</th>
                        <th>method of payment</th>
                        <th>authorised by</th>
                    </tr>
                </thead>
                <tbody id="statementtbody">
                    
                </tbody>
            </table>
        </div>
       </div>
    
    </div>
</div>
</div>
<!--add payment-->
<div class="modal fade " id="addPayment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
       <nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-cash" type="button" role="tab" aria-controls="nav-cash" aria-selected="true">Cash</button>
    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-mpesa" type="button" role="tab" aria-controls="nav-mpesa" aria-selected="false">Mpesa</button>
    <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-mpesax" type="button" role="tab" aria-controls="nav-mpesax" aria-selected="false">Mpesa x</button>
    <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-deposit" type="button" role="tab" aria-controls="nav-deposit" aria-selected="false">Deposit</button>
    <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-firstmonth" type="button" role="tab" aria-controls="nav-firstmonth" aria-selected="false">First month</button>
  </div>
</nav>
<div class="tab-content" id="nav-tabContent">
  <div class="tab-pane fade show active" id="nav-cash" role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">
     <!--   <div class="form-floating mt-1 mb-3">
             <input type="email" class="form-control" name="email" id="email"  placeholder="name@example.com" required readonly>
            <label for="email" class="form-label">house</label>
            <p></p>
        </div>
        <div class="form-floating mt-1 mb-3">
             <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
            <label for="email" class="form-label">amount</label>
            <p></p>
        </div>
        <div class="form-group mt-1 mb-3">
           <button class="btn  btn-sm btn-info"> Add payment</button>
        </div>-->
  </div>
  <div class="tab-pane fade" id="nav-mpesa" role="tabpanel" aria-labelledby="nav-profile-tab" tabindex="0">
  <div class="form-floating mt-1 mb-3">
             <input type="email" class="form-control" name="email" id="email" value="thiss" placeholder="name@example.com" required readonly>
            <label for="email" class="form-label">house</label>
            <p></p>
        </div>
        <div class="form-floating mt-1 mb-3">
             <input type="number" class="form-control" name="email" id="email" placeholder="0717119686" required>
            <label for="email" class="form-label">Tel</label>
            <p></p>
        </div>
        <div class="form-floating mt-1 mb-3">
             <input type="number" class="form-control" name="email" id="email" placeholder="name@example.com" required>
            <label for="email" class="form-label">amount</label>
            <p></p>
        </div>
        <div class="form-group mt-1 mb-3">
           <button class="btn  btn-sm btn-info"> Add payment</button>
        </div>
  </div>
  <div class="tab-pane fade" id="nav-mpesax" role="tabpanel" aria-labelledby="nav-contact-tab" tabindex="0">
    coming soon
  </div>
  <div class="tab-pane fade" id="nav-deposit" role="tabpanel" aria-labelledby="nav-contact-tab" tabindex="0">
  
  </div>
  <div class="tab-pane fade" id="nav-firstmonth" role="tabpanel" aria-labelledby="nav-contact-tab" tabindex="0">
  
  </div>
</div>
       </div>
    </div>
</div>
</div>
<!-- statemnt information-->
<div class="modal fade " id="tenantEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">statement</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
       <div class="row">
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">First name</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Last name</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Tel</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Email</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">House number</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">national id</label>
                    <p></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Contract</label>
                    <p></p>
                </div>
            </div>
        </div>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info"> Save changes</button>
       </div>
    </div>
</div>
</div>
<!--remove tenant information-->
<div class="modal fade " id="tenantRemove" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New message</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
         <p>Tenant in house nuber , location x will be removed and house declared vacant</p>
         <p class="text-danger">Are you sure you want to proceed</p>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info"> Remove</button>
       </div>
    </div>
</div>
</div>
   
</body>
<script src="../js/main.js"></script>
<script src="../js/payments.js"></script>
</html>