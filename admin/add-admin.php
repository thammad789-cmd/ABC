<?php
require_once("../assets/inc/auth.php");
require_once("../assets/inc/config.php");
require_once("../assets/inc/function.php");

if (isset($_POST['btn_add'])) {
    $name = getSafe($conn, $_POST['name']);
    $email = getSafe($conn, $_POST['email']);
    $password = getSafe($conn, $_POST['password']);
    $image = "";

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error_msg'] = "Email already exists!";
        header("Location: add-admin.php");
        exit();
    }

    // Image upload
    if (!empty($_FILES['image']['name'])) {
        $file_name = time() . "_" . basename($_FILES['image']['name']);
        $target_dir = "../assets/img/admin/";
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $file_name;
        }
    }

    // Password hash (required)
    if (!empty($password)) {
        $password_sha = hash("sha256", $password);
    } else {
        $_SESSION['error_msg'] = "Password is required!";
        header("Location: add-admin.php");
        exit();
    }

    // Insert new admin
    $sql_insert = "INSERT INTO admins (name, email, password, image) 
                   VALUES ('$name', '$email', '$password_sha', '$image')";

    if (mysqli_query($conn, $sql_insert)) {
        $_SESSION['success_msg'] = "New admin added successfully!";
        header("Location: admin-list.php");
        exit();
    } else {
        $_SESSION['error_msg'] = "Something went wrong. Try again!";
        header("Location: add-admin.php");
        exit();
    }
}
?>

<?php require_once("../assets/inc/admin-top.php"); ?>
<body>
<div class="container mt-5">
    <h3 class="mb-4"><b>Add New Admin</b></h3>
    <div class="card-header text-end mb-3">
        <a href="admin-list.php" class="btn btn-sm btn-primary">View Admin List</a>
    </div>

    <!-- Add Admin Form -->
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-6 mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-6 mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="col-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="col-6 mb-3">
                <label class="form-label">Profile Image</label>
                <input type="file" name="image" class="form-control">
            </div>
        </div>

        <button type="submit" name="btn_add" class="btn btn-success">Add Admin</button>
        <a href="dashboard.php" class="btn btn-secondary">Return to Dashboard</a>
    </form>
</div>

<?php require_once("../assets/inc/admin-bottom.php"); ?>
