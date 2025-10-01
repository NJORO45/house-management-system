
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
            .no-focus-border:focus,
.no-focus-border:active {
    outline: none;
    box-shadow: none;
    border: none;
}
        </style>
    </head>
    <body>
    <div class="container-fluid text-end text-info" style="margin:20px 5px 0 0; position:relative; cursor:pointer; font-size:20px;">
        <a href="http://localhost:8000/project/house%20management%20system/tenants/tenantLoginPage.php"><i class="fa fa-sign-in" aria-hidden="true"></i></a>
    </div>
    <div id="alert-containerthis" class="container-fluid    text-center">
            <div class="alert alert-info alert-dismissible fade  " style="display: inline-block; position:relative; " role="alert">
                <strong> </strong> 
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">x</button>
              </div>
        </div>
     <div class="bg-alert mt-5">
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="card border border-light-subtle rounded-3 shadow-lg">
                        <div class="card-header">
                            <p class="text-center">Payment page</p>
                        </div>
                        <div class="card-body">
                        <div class="row">
       
            

            <div class="">
                <div class="row mr-2">
                <div class=" pl-0 col-6 col-sm-6 mt-2">
            <div class="dropdown-container">
                <div class="dropdown-selected"  id="selectDropdown">Select a location<i class="fa fa-chevron-down" aria-hidden="true"></i></div>
                 <ul class="dropdown-list" id="selectLocationss">
                    
                 </ul>
            </div>
            </div>
            <div class="col-6 col-sm-6 mt-2">
            <div class="dropdown-container">
                <div class="dropdown-selected" id="houseDropdown">Select a house<i class="fa fa-chevron-down" aria-hidden="true"></i></div>
                    <ul class="dropdown-list" id="selectHousess">

                    </ul>
            </div>
            </div>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group mt-1 mb-3 w-auto">
                    <label for="email" class="form-label text-center">Tel</label>
                    <input type="text" class="form-control" name="tel" id="tel" inputmode="tel" placeholder="Enter phone number" required>
                    <p class="phoneAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group mt-1 mb-3">
                    <label for="number" class="form-label">Amount</label>
                    <input type="number" class="form-control" name="amount" id="amount" inputmode="tel" placeholder="not less than 100" required>
                    <p class="amountAlert"></p>
                </div>
            </div>
           <div class="form-group text-center">
              <input type="button" class="btn btn-sm btn-info" id="preceedbtn" value="proceed"/>
           </div>
        </div> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
    </body>
    <script src="index.js"> </script>
</html>