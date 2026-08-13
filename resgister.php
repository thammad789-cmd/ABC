<?php
require_once("./assets/inc/config.php");
require_once("./assets/inc/function.php");
require_once("./assets/inc/top.php");
$msg = "";
if (isset($_POST["btn_register"])) {
    $name = getSafe($conn, $_POST["name"]);
    $email = getSafe($conn, $_POST["email"]);
    $password = getSafe($conn, $_POST["password"]);
    $repassword = getSafe($conn, $_POST["repassword"]);
    $created_at = date('Y-m-d');
    $_SESSION['NAME'] = $name;
$resCheckUserExist = mysqli_query($conn,"select * from users where email='$email'");
if(mysqli_num_rows($resCheckUserExist)>0){
   $msg = '<div class="alert alert-danger">Email already exist.</div>';
}else{
    if ($password !== $repassword) {
        $msg = '<div class="alert alert-danger">Passwords do not match!</div>';
    } else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, created_at)
                VALUES ('$name', '$email', '$hashedPassword', '$created_at')";
        $res = mysqli_query($conn, $sql);

       if ($res) {
    $_SESSION['register_success'] = "Account created successfully! You can now log in.";
    header("Location: login.php");
    exit;
} else {
    $msg = '<div class="alert alert-danger">Failed to create account.</div>';
}

    }
}
}
?>

<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card p-4">
        <div class="card-body">
          <h3 class="text-center mb-4">Create Account</h3>

          <?php if ($msg != "") echo $msg; ?>

          <form method="POST" action="" id="registerForm">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" name="name" id="name" placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
            </div>

            <!-- Password -->
            <div class="form-group mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                  <i class="fa fa-eye-slash"></i>
                </button>
              </div>
              <small id="pwMessage" class="text-danger"></small>
            </div>

            <!-- Repassword -->
            <div class="form-group mb-3">
              <label class="form-label">Confirm Password</label>
              <div class="input-group">
                <input type="password" name="repassword" id="repassword" class="form-control" placeholder="Confirm Password" required>
                <button class="btn btn-outline-secondary" type="button" id="toggleRepassword">
                  <i class="fa fa-eye-slash"></i>
                </button>
              </div>
              <small id="matchMessage" class="text-danger"></small>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary" id="submitBtn" name="btn_register" disabled>Register</button>
            </div>
          </form>

          <p class="text-center mt-3 mb-0">
            Already have an account? <a href="login.php" class="text-decoration-none">Login</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Include jQuery (latest version) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(function () {
  const $password = $('#password');
  const $repassword = $('#repassword');
  const $pwMessage = $('#pwMessage');
  const $matchMessage = $('#matchMessage');
  const $submitBtn = $('#submitBtn');

  // Strong password pattern: 8+ chars, 1 uppercase, 1 number, 1 special char
  const strongRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;

  function validatePasswords() {
    const pw = $password.val();
    const repw = $repassword.val();

    if (pw.length === 0) {
      $pwMessage.text('');
      $password.removeClass('is-invalid is-valid');
    } else if (!strongRegex.test(pw)) {
      $pwMessage.html('Password must be at least 8 characters and include:<br>• 1 uppercase<br>• 1 number<br>• 1 special character (!@#$%^&*)');
      $password.addClass('is-invalid').removeClass('is-valid');
    } else {
      $pwMessage.text('Strong password').removeClass('text-danger').addClass('text-success');
      $password.addClass('is-valid').removeClass('is-invalid');
    }

    if (repw.length > 0) {
      if (pw !== repw) {
        $matchMessage.text('Passwords do not match').removeClass('text-success').addClass('text-danger');
        $repassword.addClass('is-invalid').removeClass('is-valid');
      } else {
        $matchMessage.text('Passwords match').removeClass('text-danger').addClass('text-success');
        $repassword.addClass('is-valid').removeClass('is-invalid');
      }
    } else {
      $matchMessage.text('');
    }

    // Enable button only if both are valid
    const canSubmit = strongRegex.test(pw) && pw === repw;
    $submitBtn.prop('disabled', !canSubmit);
  }

  $password.on('input', validatePasswords);
  $repassword.on('input', validatePasswords);

  // Toggle password visibility
  $('#togglePassword').on('click', function () {
    const type = $password.attr('type') === 'password' ? 'text' : 'password';
    $password.attr('type', type);
    $(this).find('i').toggleClass('fa-eye fa-eye-slash');
  });

  $('#toggleRepassword').on('click', function () {
    const type = $repassword.attr('type') === 'password' ? 'text' : 'password';
    $repassword.attr('type', type);
    $(this).find('i').toggleClass('fa-eye fa-eye-slash');
  });
});
</script>

<?php require_once("./assets/inc/bottom.php"); ?>
