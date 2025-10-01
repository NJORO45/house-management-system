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
        <div class="container mt-3 text-end" >
            <div class="alert alert-info alert-dismissible fade  " style="display: inline-block;  " role="alert">
                <strong>Login successfull </strong> 
                <button type="button" class="btn-close no-focus-border"  id="Close"></button>
              </div>
        </div>
     <div class="bg-alert ">
        <div class="container">
            <div class="row justify-content-center ">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="card border border-light-subtle rounded-3 shadow-lg">
                        <div class="card-body">
                            <h2 class="fs-4 fw-normal text-center text-secondary mb-4">Tenant login</h2>
                            <h2 class="fs-6 fw-normal text-center text-secondary mb-4">Sign in to your account</h2>
                            <form>
                                <div class="row overflow-hidden">
                                    <div class="col-12">
                                        <div class="form-floating mt-1 mb-3">
                                          <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" >
                                          <label for="email" class="form-label">Email</label>
                                          <p id="emailError" class="text-danger"></p>
                                        </div>
                                      </div>
                                      <div class="col-12">
                                        <div class="form-floating mb-3">
                                          <input type="password" class="form-control" name="password" id="password" placeholder="name@example.com" />
                                          <label for="password" class="form-label">Password</label>
                                          <p id="passError" class="text-danger"></p>
                                        </div>
                                      </div>
                                      <div class="col-12">
                                        <a href="forgetpsswordform.php" class="text-decoration-none">Forgot password</a>
                                      </div>
                                      <div class="col-12">
                                        <a href="../index.html" class="text-decoration-none">Staff page</a>
                                      </div>
                                      <div class="col-12 text-start">
                                       <div >
                                        <button type="button" class="btn btn-md btn-success mt-3" id="btn" >login</button>
                                       </div>
                                      </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
    </body>
    <script src="tenantOutho.js"> </script>
</html>