<?php
 require_once("../assets/inc/auth.php");
require_once("../assets/inc/admin-top.php");

// Update status
if (isset($_GET["status"]) && isset($_GET["id"])) {
    $status = getSafe($conn, $_GET["status"]);
    $id = getSafe($conn, $_GET["id"]);
    mysqli_query($conn, "UPDATE products SET status='$status' WHERE id='$id'");
    $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
        <strong>Success!</strong> Product status updated.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    header("Location: products.php");
    exit;
}

// Delete
if (isset($_POST["btn_del"])) {
    $id = getSafe($conn, $_POST["del_id"]);
    $res = mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
    $_SESSION["msg"] = $res ? 
        '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <strong>Success!</strong> Product deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>'
        :
        '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Error!</strong> Failed to delete product.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    header("Location: products.php");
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
                        <?php
                    if (isset($_SESSION["msg"])) {
                        echo $_SESSION["msg"];
                        unset($_SESSION["msg"]);
                    }
                    ?>
                        <div class="card-header text-end">
                            <a href="manage-products.php" class="btn btn-sm btn-primary">Add New</a>
                        </div>
                        <div class="card-body">
                            <div class="dt-responsive table-responsive">
                                <table
                                    class="table table-hover table-striped table-bordered text-center text-capitalize">
                                    <thead class="fw-bold text-uppercase text-white bg-primary">
                                        <tr>
                                            <th>#Sr</th>
                                            <th>ID</th>
                                            <th>Category</th>
                                            <th>Title</th>
                                            <th>Label</th>                                         
                                            <th>Image</th>
                                            <th>Short Description</th>
                                            <th>Long Description</th>
                                            <th>Price</th>
                                            <th>Old Price</th>
                                            <th>Quantity</th>
                                            <th>Rating</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
$sql = "SELECT * FROM products ORDER BY id DESC"; 
$res = mysqli_query($conn, $sql); 
if (mysqli_num_rows($res) > 0) {     
    $sr = 1;
    while ($row = mysqli_fetch_assoc($res)) { 
        $category_id = $row["category_id"];
        $rescat = mysqli_query($conn, "SELECT title FROM categories WHERE id = '$category_id' AND status = '1' LIMIT 1");
        $rowcat = mysqli_fetch_assoc($rescat);
      if ($rowcat) {
    $category_name = $rowcat['title'];
} else {
    $category_name = '';
}
?>
                                        <tr>
                                            <td><?php echo $sr++; ?></td>
                                            <td><?php echo $row["id"]; ?></td>
                                            <td><?php echo $category_name; ?></td>
                                            <td><?php echo $row["title"]; ?></td>
                                            <td><?php echo $row["label"]; ?></td>
                                            <td>
                                                <?php if (!empty($row["image"]) && file_exists("../assets/img/products/" . $row["image"])) { ?>
                                                <img src="../assets/img/products/<?php echo $row["image"]; ?>"
                                                    alt="Product Image" width="70" height="70"
                                                    style="object-fit:cover; border-radius:8px;">
                                                <?php } else { ?>
                                                <span class="text-muted">No Image</span>
                                                <?php } ?>
                                            </td>
                                            <td><?php echo $row["short_desc"]; ?></td>
                                            <td><?php echo $row["long_desc"]; ?></td>
                                            <td><?php echo $row["price"]; ?></td>
                                            <td><?php echo $row["mrp"]; ?></td>
                                            <td><?php echo $row["qty"]; ?></td>
                                            <td><?php echo $row["rating"]; ?></td>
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
                                                        onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                                </form>
                                                <form action="manage-products.php" method="get" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                                    <button class="btn btn-sm btn-warning"
                                                        name="btn_update">Update</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php }  
                                    } else {
                                        echo '<tr><td colspan="15">No products found.</td></tr>';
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