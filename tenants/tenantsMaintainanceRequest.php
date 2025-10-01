<?php
include("../php/db_con.php");
include("functions.php");
//$user_data = check_login($con);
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
                <a href="addPayments.php"><i class="fa fa-money" ></i>Add payment</a>
            </li>
            <li>
                <a href="tenantStatement.php"><i class="fa fa-book" aria-hidden="true"></i>Statement</a>
            </li>
            <li>
                <a href="tenantsComplaints.php"><i class="fa fa-list" aria-hidden="true"></i>Complaints</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-wrench" aria-hidden="true"></i>Maintainance request</a>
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
                <li class="nav-item">Welcome back,</li>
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
        <h5 class="fs-6">Dashboard/Maintanance</h5>
        <i class="fa fa-plus-circle text-primary addTenants" aria-hidden="true" style="font-size: 25px;" data-bs-toggle="modal" data-bs-target="#addMaintainance"></i>
    </div>
    
    <div class="container-fluid">
        <div class="table  d-flex justify-content-center align-items-center">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Tracking no.</th>
                        <th>request</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="text-center">No requests posted</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
<!--add tenants -->
    <div class="modal fade " id="addMaintainance" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Maintainance request tab</h5>
        <button type="button" class="close border border-none" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
       <div class="modal-body">
       <div class="row">
       <div class="col-12">
             <label class="form-label">Maintainance request text</label>
            <textarea rows="4" class="form-control"></textarea>    
        </div>
       <div class="modal-footer">
          <button class="btn  btn-sm btn-info" id="postrequest" > Post</button>
       </div>
    </div>
</div>
</div>

</body>
<script src="index.js"></script>
<script src="postMaintainance.js"></script>

</html>