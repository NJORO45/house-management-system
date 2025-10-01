<?php
include("php/db_con.php");

$token = $_GET['token']; // Get token from URL

// Get token from database and check if it is expired
$query = mysqli_query($con, "SELECT `passwordresettokenexpiry` FROM `users` WHERE `passwordresettoken`='$token'");
$fetchdata = mysqli_fetch_assoc($query);

// Create DateTime objects for current time and expiry time
$nowdate = new DateTime("now", new DateTimeZone('GMT+3'));
$expiry = new DateTime($fetchdata['passwordresettokenexpiry']);


?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="bootstrap5.2.3/css/bootstrap.min.css"/>
        <link rel="stylesheet" href="style.css"/>
        <script src="https://use.fontawesome.com/2c1d531397.js"></script>
        <script src="jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
       <!-- Bootstrap 5 JS (Popper is already included in Bootstrap 5 bundle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

      
        <title></title>
        <style>
            .no-focus-border:focus,
.no-focus-border:active {
    outline: none;
    box-shadow: none;
    border: none;
}
        </style>
    </head>
    <body>
    <div id="alert-containerthis" class="container mt-3 text-end">
            <div class="alert alert-info alert-dismissible fade  " style="display: inline-block;  " role="alert">
                <strong> </strong> 
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
    </div>
     <div class="bg-alert ">
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="card border border-light-subtle rounded-3 shadow-lg">
                        <div class="card-body">
                            <h2 class="fs-6 fw-normal text-center text-secondary mb-4">Reset password form</h2>
                            <form>
                                <div class="row overflow-hidden">
                                    <?php
                                    if($expiry > $nowdate){
                                        ?>
                                        <div class="col-12">
                                        <div class="form-floating mt-1 mb-3">
                                            <input type="text" id="token" class="form-control" value="<?php echo $token;?>" hidden>
                                        </div>
                                      </div>
                                        <div class="col-12">
                                        <div class="form-floating mt-1 mb-3">
                                            <input type="password" id="newpassword" class="form-control" name="" placeholder="">
                                            <label for="password" class="form-label">New password</label>
                                            <p id="newpasswordError" class="text-danger"></p>
                                        </div>
                                      </div>
                                      <div class="col-12">
                                        <div class="form-floating mt-1 mb-3">
                                            <input class="form-control" id="confirmpassword" placeholder="">
                                            <label class="form-label">Confirm new password</label>
                                            <p id="confirmpasswordError" class="text-danger"></p>
                                        </div>
                                      </div>

                                      <div class="col-12 text-center">
                                       <div >
                                        <button type="button" class="btn btn-md btn-success" id="resetpasswordlink" >Reset password</button>
                                       </div>
                                      </div>
                                        <?php
                                    }else{
                                      ?>
                                      <div class="col-12">
                                          <p  class="text-danger">The token has expired. Please request a new password reset<a href="http://localhost:8000/project/house%20management%20system/forgetpsswordform.php"> link.</a></p>
                                      </div>
                                       
                                      <?php
                                    }
                                    ?>
                                    
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
    </body>
    <script src="./js/resetpasswordlink.js"> </script>
</html>