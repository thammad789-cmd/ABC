<?php
 require_once("../assets/inc/auth.php");
require_once("../assets/inc/admin-top.php");
// Update status
if (isset($_GET["status"]) && isset($_GET["id"])) {
    $status = getSafe($conn, $_GET["status"]);
    $id = getSafe($conn, $_GET["id"]);
    mysqli_query($conn, "UPDATE categories SET status='$status' WHERE id='$id'");
}
// Delete
if (isset($_POST["btn_del"])) {
    $id = getSafe($conn, $_POST["del_id"]);
    mysqli_query($conn, "DELETE FROM categories WHERE id='$id'");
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
                            <a href="manage-categories.php" class="btn btn-sm btn-primary">Add New</a>
                        </div>
                        <div class="card-body">
                            <div class="dt-responsive table-responsive">
                                <table
                                    class="table table-hover table-striped table-bordered text-center text-capitalize">
                                    <thead class="fw-bold text-uppercase text-white bg-primary">
                                        <tr>
                                            <th>#Sr</th>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Status</th>
                                            <th>Created at</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $sql = "SELECT * FROM categories ORDER BY id DESC"; 
                                        $res = mysqli_query($conn, $sql); 
                                        if (mysqli_num_rows($res) > 0) {     
                                            $sr = 1;
                                            while ($row = mysqli_fetch_assoc($res)) { ?>
                                        <tr>
                                            <td><?php echo $sr++; ?></td>
                                            <td><?php echo $row["id"]; ?></td>
                                            <td><?php echo$row["title"]; ?></td>
                                            <td>
                                                <?php 
                                                if ($row["status"] == 1) {
                                                    echo '<a href="?status=0&id='. $row["id"] .'" class="btn btn-sm btn-success">Active</a>';
                                                } else {
                                                    echo '<a href="?status=1&id='. $row["id"] .'" class="btn btn-sm btn-warning">Inactive</a>';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $row["created_at"]; ?></td>
                                            <td class="d-flex gap-2 justify-content-center">
                                                <form action="" method="post" style="display:inline;">
                                                    <input type="hidden" name="del_id"
                                                        value="<?php echo $row["id"]; ?>">
                                                    <button class="btn btn-sm btn-danger" name="btn_del"
                                                        onclick="return confirm('Are you sure you want to delete this category?')">
                                                        Delete
                                                    </button>
                                                </form>
                                                <form action="manage-categories.php" method="get">
                                                    <input type="hidden" name="id" value="<?php echo $row["id"]?>">
                                                    <button class="btn btn-sm btn-primary" name="btn_update">update
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php 
                                            }  
                                        } else {
                                            echo '<tr><td colspan="6">No categories found.</td></tr>';
                                        }     
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <?php 
    require_once("../assets/inc/admin-footer.php"); 
    require_once("../assets/inc/admin-bottom.php");
    ?>
</body>