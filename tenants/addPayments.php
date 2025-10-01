<?php
include("../php/db_con.php");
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
        </style>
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
                <a href="tenantshomepage.php"><i class="fa fa-home " aria-hidden="true"></i>home</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-money" ></i>Add payment</a>
            </li>
            <li>
                <a href="tenantStatement.php"><i class="fa fa-book" aria-hidden="true"></i>Statement</a>
            </li>
            <li>
                <a href="tenantsComplaints.php"><i class="fa fa-list" aria-hidden="true"></i>Complaints</a>
            </li>
            <li>
                <a href="tenantsMaintainanceRequest.php"><i class="fa fa-wrench" aria-hidden="true"></i>Maintainance request</a>
            </li>
            <li id="logout">
                <a href="#home"><i class="fa fa-sign-out" aria-hidden="true"></i>Logout</a>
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
                <li class="nav-item">Welcome back, <?php echo $user_data['first_name'];?></li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#home" id="dropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-user"></i>
                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end w-auto" aria-labelledby="dropdownMenuLink">
                        <li><a class="dropdown-item w-auto" href="#">Account</a></li>
                        <li><a class="dropdown-item w-auto" href="#">Settings</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="container-fluid d-flex justify-content-between mr-4">
        <h5 class="fs-6">Dashboard/Payment</h5>
       
    </div>
    
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Make payment</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="form-check">
                                <input id="adminRadio" value="admin" type="radio"/>
                                <label>Safaricom</label>
                            </div>
                            <div class="form-check mb-3">
                                <input id="staffRadio" value="staff" type="radio" />
                                <label>Airtel</label>
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                           <input class="form-control" placeholder="e.g 0717700000"/>
                            <label class="form-label">Tel</label> 
                        </div>
                        <div class="form-floating">
                           <input class="form-control" placeholder="min 100kes"/>
                            <label class="form-label">Amount</label> 
                        </div>
                        <div class="form-group m-3 text-center">
                            <input  class="btn btn-info" type="button" value="Proceed"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!--add tenants -->
    <div class="modal fade " id="addTenants" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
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
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="Fname" id="Fname" placeholder="name@example.com" required>
                    <label for="email" class="form-label">First name</label>
                    <p class="fAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="Lname" id="Lname" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Last name</label>
                    <p class="lAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group mt-1 mb-3">
                    <label for="email" class="form-label">Tel</label>
                    <input type="text" class="form-control" name="tel" id="tel" inputmode="tel" placeholder="Enter phone number" required>
                    <p class="phoneAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Email</label>
                    <p class="emailAlert"></p>
                </div>
            </div>

            <div class="col-12 col-sm-6 mt-2">
            <div class="dropdown-container">
                <div class="dropdown-selected"  id="selectDropdown">Select a location<i class="fa fa-chevron-down" aria-hidden="true"></i></div>
                 <ul class="dropdown-list" id="selectLocationss">
                    
                 </ul>
            </div>
            </div>
            <div class="col-12 col-sm-6 mt-2">
            <div class="dropdown-container">
                <div class="dropdown-selected" id="houseDropdown">Select a house<i class="fa fa-chevron-down" aria-hidden="true"></i></div>
                    <ul class="dropdown-list" id="selectHousess">

                    </ul>
            </div>
            </div>
            <p id="locationError" class="text-danger"></p>
            
            <div class="col-12">
                <div class=" mt-1 mb-3">
                <label for="formFileSm" class="form-label">national id</label>
                <input class="form-control form-control-sm" id="nationalId" type="file" accept="image/png, image/jpeg, image/gif, application/pdf" value="" />
                    <p class="ms-4">jpg, jpeg ,png ,pdf</p>
                </div>
            </div>
            <div class="col-12">
                <div class=" mt-1 mb-3">
                   <label for="formFileSm" class="form-label">Contract</label>
                   <input class="form-control form-control-sm" id="contract" type="file" accept="image/png, image/jpeg, image/gif,image/jpg, application/pdf"/>
                    <p class="ms-4">   jpg, jpeg ,png ,pdf</p>
                </div>
            </div>
        </div>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="addTenants" > Add tenant</button>
       </div>
    </div>
</div>
</div>

<!--tenant infomation-->
<div class="modal fade " id="tenantInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tenant info</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
            <div class="row">
             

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
  </div>
</nav>
<div class="tab-content" id="nav-tabContent">
  <div class="tab-pane fade show active" id="nav-cash" role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">
        <div class="form-floating mt-1 mb-3">
             <input type="email" class="form-control" name="email" id="email" value="thiss" placeholder="name@example.com" required readonly>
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
        </div>
  </div>
  <div class="tab-pane fade" id="nav-mpesa" role="tabpanel" aria-labelledby="nav-profile-tab" tabindex="0">
  <div class="form-floating mt-1 mb-3">
             <input type="email" class="form-control" name="email" id="email" value="thiss" placeholder="name@example.com" required readonly>
            <label for="email" class="form-label">house</label>
            <p></p>
        </div>
        <div class="form-floating mt-1 mb-3">
             <input type="email" class="form-control" name="email" id="email" placeholder="0717119686" required>
            <label for="email" class="form-label">Tel</label>
            <p></p>
        </div>
        <div class="form-floating mt-1 mb-3">
             <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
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
</div>
       </div>
    </div>
</div>
</div>
<!-- edit tenant information-->
<div class="modal fade " id="tenantEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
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
          
            
        </div>
       </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="saveChanges"> Save changes</button>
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
<script src="index.js"></script>

</html>