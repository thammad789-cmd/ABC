<?php
require_once("../assets/inc/config.php");
require_once("../assets/inc/function.php");
ob_start();
session_start();
// Handle login
if (isset($_POST["btn_login"])) {
    $email = getSafe($conn, $_POST["email"]);
    $password = getSafe($conn, $_POST["password"]);
    $password_sha = hash("sha256", $password);
    $sql = "SELECT * FROM `admins` WHERE `email` = '$email' AND `password` = '$password_sha'";
    $res = mysqli_query($conn, $sql);
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $_SESSION['is_logged_in'] = true;
        $_SESSION['NAME'] = $row["name"];
        $_SESSION['EMAIL'] = $row["email"];
        $_SESSION['IMAGE'] = $row["image"];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = '<div class="alert alert-danger alert-dismissible fade show position-fixed" 
        style="top:10px; right:10px; z-index:9999" role="alert">
            <strong>Wrong email or password</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
}
?>

<?php require_once("../assets/inc/admin-top.php"); ?>

<body>
    <div class="auth-main">
        <div class="auth-wrapper v3">
            <div class="auth-form">
                <div class="auth-header text-center">
                    <a href="#"><img src="../assets/images/logo-dark.svg" alt="Logo"></a>
                </div>

                <div class="card my-5 shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-end mb-4">
                            <h3 class="mb-0"><b>Login</b></h3>
                        </div>

                        <?php if (isset($error)) echo $error; ?>

                        <form method="POST" action="">
                            <div class="form-group mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Email Address"
                                    required>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleButton"
                                        onclick="togglePassword()">
                                        <i id="toggleIcon" class="fa fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-4 mx-auto">
                                <div class="col-12"><a href="forgot-password.php">Forgot Password</a></div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="btn_login" class="btn btn-primary">Login</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require_once("../assets/inc/admin-bottom.php"); ?>