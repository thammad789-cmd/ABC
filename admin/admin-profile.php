<?php
require_once("../assets/inc/auth.php");
require_once("../assets/inc/config.php");
require_once("../assets/inc/function.php");

$email = $_SESSION['EMAIL'];

// Fetch current admin data
$sql = "SELECT * FROM admins WHERE email = '$email' LIMIT 1";
$res = mysqli_query($conn, $sql);
$admin = mysqli_fetch_assoc($res);

if (isset($_POST['btn_update'])) {
    $name = getSafe($conn, $_POST['name']);
    $new_email = getSafe($conn, $_POST['email']);
    $password = getSafe($conn, $_POST['password']);
    $image = $admin['image']; 
    // image upload
    if (!empty($_FILES['image']['name'])) {
        $file_name = time() . "_" . basename($_FILES['image']['name']);
        $target_dir = "../assets/img/admin/";
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Delete old image if exists
            if (!empty($admin['image']) && file_exists($target_dir . $admin['image'])) {
                unlink($target_dir . $admin['image']);
            }
            $image = $file_name;
        }
    }
    // password update
    if (!empty($password)) {
        $password_sha = hash("sha256", $password);
        $sql_update = "UPDATE admins 
                       SET name='$name', email='$new_email', password='$password_sha', image='$image' 
                       WHERE email='$email'";
    } else {
        $sql_update = "UPDATE admins 
                       SET name='$name', email='$new_email', image='$image' 
                       WHERE email='$email'";
    }

    if (mysqli_query($conn, $sql_update)) {
        $_SESSION['NAME'] = $name;
        $_SESSION['EMAIL'] = $new_email;
        $_SESSION['IMAGE'] = $image;
        $_SESSION['success_msg'] = "Profile updated successfully!";
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error_msg'] = "Something went wrong. Try again!";
        header("Location: dashboard.php");
        exit();
    }
}
?>

<?php require_once("../assets/inc/admin-top.php"); ?>
<body>
<div class="container mt-5">

    <h3 class="mb-4"><b>Edit Profile</b></h3>
    <div class="card-header text-end mb-3">
        <a href="dashboard.php" class="btn btn-sm btn-primary">Return To Dashboard</a>
    </div>

    <!-- Profile Form -->
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
        <div class="col-6 mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" 
                   value="<?php echo $admin['name']; ?>" required>
        </div>

        <div class="col-6 mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control"
                   value="<?php echo $admin['email']; ?>" required>
        </div>

        <div class="col-6 mb-3">
            <label class="form-label">New Password (optional)</label>
            <input type="password" name="password" class="form-control" 
                   placeholder="Leave blank to keep current">
        </div>

        <div class="col-6 mb-3">
            <label class="form-label">Profile Image</label><br>
            <?php 
                $imagePath = !empty($admin['image']) 
                    ? "../uploads/admins/" . $admin['image']
                    : "../assets/images/user/avatar-2.jpg";
            ?>
            <input type="file" name="image" class="form-control">
        </div>
</div>
        <button type="submit" name="btn_update" class="btn btn-primary">Save Changes</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once("../assets/inc/admin-bottom.php"); ?>
