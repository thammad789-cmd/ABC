 <?php require_once("./assets/inc/top.php");?>
<!-- [Head] end -->
<!-- [Body] Start -->

<body>
  <!-- [ Pre-loader ] start -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>
  <!-- [ Pre-loader ] End -->

  <div class="col-6 mx-auto auth-main">
    <div class="auth-wrapper v3">
      <div class="auth-form">
       
        <div class="card my-5">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-4">
              <h3 class="mb-0"><b>Forgot Password</b></h3>
              <a href="login.php" class="link-primary">Back to Login</a>
            </div>
            <div class=" col-8 mx-auto form-group mb-3">
              <input type="email" class="form-control" id="floatingInput" placeholder="Email Address">
            </div>
            <div class="col-6 mx-auto d-grid mt-5">
              <button type="button" class="btn btn-primary">Send Password Reset Email</button>
            </div>
          </div>
        </div>
        <div class="auth-footer row">
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->
  <!-- Required Js -->
   <?php require_once("./assets/inc/bottom.php");?>