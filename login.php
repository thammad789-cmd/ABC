<?php
require_once("./assets/inc/config.php");
require_once("./assets/inc/function.php");
require_once("./assets/inc/top.php");
if (isset($_POST["btn_login"])) {
    $email = getSafe($conn,$_POST["email"]);
    $password = getSafe($conn,$_POST["password"]);
     $sql = "SELECT * FROM `users` WHERE `email` = '$email'";
$res = mysqli_query($conn, $sql);
   if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        if (password_verify($password, $row["password"])) {
            $_SESSION['is_logged_in'] = true;
             $_SESSION['user_id'] = $row["id"];
            $_SESSION['NAME'] = $row["name"];
            $_SESSION['EMAIL'] = $row["email"];
            header("Location: index.php");
            exit();
        }else {
            $error = '<div class="alert alert-danger alert-dismissible fade show position-fixed" 
                style="top:10px; right:10px; z-index:9999" role="alert">
                <strong>Wrong email or password</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
    }else {
            $error = '<div class="alert alert-danger alert-dismissible fade show position-fixed" 
                style="top:10px; right:10px; z-index:9999" role="alert">
                <strong>Wrong email or password</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
}
?>

<body>
<div class="col-6 mx-auto auth-main">
    <div class="auth-wrapper v3">
        <div class="auth-form">
           <div class="auth-header col-10 mx-auto">
    <?php
    $successMsg = '';
    if (isset($_SESSION['register_success'])) {
        $successMsg = '<div class="alert alert-success alert-dismissible fade show position-fixed" 
            style="top:10px; right:10px; z-index:9999" role="alert">
            <strong>' . $_SESSION['register_success'] . '</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
        unset($_SESSION['register_success']); 
    }
    if (!empty($successMsg)) {
        echo $successMsg;
    }
    if (!empty($error)) {
        echo $error;
        $error = '';
    }
    ?>
     <?php
                        if (isset($_SESSION["msg"])) {
                            echo $_SESSION["msg"];
                            unset($_SESSION["msg"]);
                        }
                        ?>
</div>

            <div class="card my-5 shadow">
                <div class="card-body">
                    <div class="mb-4 col-4 mx-auto text-center">
                        <h3 class="mb-0"><b>Login</b></h3>
                    </div>
<div class="text-end">
                            <a href="index.php" class="btn btn-sm btn-primary">Back to shopping</a>
                        </div>
                    <div class="col-8 mx-auto">
                        <form method="POST" action="">
                            <div class="form-group mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleButton" onclick="togglePassword()">
                                        <i id="toggleIcon" class="fa fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="text-center mt-3 mb-2">
                                <a href="foget-password.php">Forgot Password?</a>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="btn_login" class="btn btn-primary">Login</button>
                            </div>

                            <p class="text-center mt-3 mb-0">
                                Don’t have an account? <a href="resgister.php" class="text-decoration-none">Register</a>
                            </p>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once("./assets/inc/bottom.php"); ?>

