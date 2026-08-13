<?php
 require_once("../assets/inc/auth.php");
require_once("../assets/inc/admin-top.php");

// Initialize empty variables
$row = [
    "title" => "",
    "status" => "1"
];
// button and page heading default
$pageFilter = "Add Category";
// Load editing
if (isset($_GET["id"]) && !empty($_GET["id"])) {
    $id = getSafe($conn, $_GET["id"]);
    $pageFilter = "Update Category";
    $res = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id'");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
    } else {
        $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Error!</strong> Category not found.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
        exit;
    }
}

// Add or Update Data
if (isset($_POST["btn_submit"])) {
    $txt_title = getSafe($conn, $_POST["txt_title"]);
    $txt_status = getSafe($conn, $_POST["txt_status"]);
    $created_at = date('Y-m-d');
    $pageFilter = "ADD CATEGORY";
    if (isset($_GET["id"]) && !empty($_GET["id"])) {
        // Update existing category
        $sql = "UPDATE categories SET title='$txt_title', status='$txt_status' WHERE id='$id'";
        $res = mysqli_query($conn, $sql);
        $msg = $res
            ? '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                    <strong>Success!</strong> Category updated successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>'
            : '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                    <strong>Failed!</strong> Category not updated.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>';
    } else {
        // Add new category
        $sql = "INSERT INTO categories (title, status, created_at)
                VALUES ('$txt_title', '$txt_status', '$created_at')";
        $res = mysqli_query($conn, $sql);
        $msg = $res
            ? '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                    <strong>Success!</strong> Category added successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>'
            : '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                    <strong>Failed!</strong> Category not added.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>';
    }

    $_SESSION["msg"] = $msg;
    header("Location: categories.php");
    exit;
}

// Status Update
if (isset($_GET["status"]) && $_GET["status"] != "") {
    $status = getSafe($conn, $_GET["status"]);
    $id = getSafe($conn, $_GET["id"]);
    if ($status == "delete") {
        $res = mysqli_query($conn, "DELETE FROM categories WHERE id='$id'");
        $msg = $res ?
            '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                <strong>Success!</strong> Category deleted successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>' :
            '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                <strong>Failed!</strong> Category not deleted.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    } else {
        $res = mysqli_query($conn, "UPDATE categories SET status='$status' WHERE id='$id'");
        $msg = $res ?
            '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                <strong>Success!</strong> Status updated successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>' :
            '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                <strong>Failed!</strong> Status not updated.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    }

    $_SESSION["msg"] = $msg;
    exit;
}
?>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
<?php require_once("../assets/inc/admin-nav.php"); ?>
<?php require_once("../assets/inc/admin-header.php"); ?>

<section class="pc-container">
    <div class="pc-content">
        <?php require_once("../assets/inc/admin-breadcrumb.php"); ?>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header text-end">
                        <a href="categories.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <h1 class="mb-5" ><?php echo $pageFilter ;?></h1>
                        <?php
                        if (isset($_SESSION["msg"])) {
                            echo $_SESSION["msg"];
                            unset($_SESSION["msg"]);
                        }
                        ?>
                        <form id="validate-me" class="validate-me row" action="" method="post" enctype="multipart/form-data">
                            <div class="form-group row">
                                <div class="col-lg-3 col-md-4">
                                    <label for="txt_title">Title</label>
                                    <input type="text" name="txt_title" id="txt_title" class="form-control"
                                           required value="<?php echo $row['title']; ?>">
                                </div>

                                <div class="col-lg-3 col-md-4">
                                    <label for="txt_status">Status</label>
                                    <select name="txt_status" id="txt_status" class="form-control" required>
                                        <option value="1" <?php echo ($row['status'] == '1') ? 'selected' : ''; ?>>Active</option>
                                        <option value="0" <?php echo ($row['status'] == '0') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12 mt-3">
                                <button class="btn btn-primary" type="submit" name="btn_submit"><?php echo $pageFilter ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require_once("../assets/inc/admin-footer.php"); ?>
<?php require_once("../assets/inc/admin-bottom.php"); ?>
