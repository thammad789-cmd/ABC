<?php
require_once("../assets/inc/auth.php");
require_once("../assets/inc/config.php");
require_once("../assets/inc/function.php");

// Delete admin
if (isset($_POST["btn_del"])) {
    $id = getSafe($conn, $_POST["del_id"]);

    // Optional: Delete image if exists
    $res_img = mysqli_query($conn, "SELECT image FROM users WHERE id='$id'");
    if ($res_img && mysqli_num_rows($res_img) > 0) {
        $img_row = mysqli_fetch_assoc($res_img);
        $img_path = "../assets/img/users/" . $img_row['image'];
        if (!empty($img_row['image']) && file_exists($img_path)) {
            unlink($img_path);
        }
    }

    if (mysqli_query($conn, "DELETE FROM users WHERE id='$id'")) {
        $_SESSION['success_msg'] = "User deleted successfully!";
    } else {
        $_SESSION['error_msg'] = "Error deleting User!";
    }
    header("Location: users-list.php");
    exit();
}

// Fetch all users
$sql = "SELECT * FROM users ORDER BY id DESC";
$res = mysqli_query($conn, $sql);
?>

<?php require_once("../assets/inc/admin-top.php"); ?>

<body>
    <div class="container mt-5">
        <h3 class="mb-4"><b>Users List</b></h3>
        <?php if (isset($_SESSION['success_msg'])) { ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['success_msg']; 
                    unset($_SESSION['success_msg']);
                ?>
            </div>
        <?php } ?>

        <?php if (isset($_SESSION['error_msg'])) { ?>
            <div class="alert alert-danger">
                <?php 
                    echo $_SESSION['error_msg']; 
                    unset($_SESSION['error_msg']);
                ?>
            </div>
        <?php } ?>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Users</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                           if (mysqli_num_rows($res) > 0) {
                                $i = 1;
                                while ($row = mysqli_fetch_assoc($res)) {
                            ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row["created_at"]; ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="del_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="btn_del" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this admin?');">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center">No users found.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">Return to Dashboard</a>
    </div>

    <?php require_once("../assets/inc/admin-bottom.php"); ?>
</body>
</html>
