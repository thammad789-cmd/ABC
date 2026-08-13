<?php
require_once("../assets/inc/auth.php");
require_once("../assets/inc/admin-top.php");

// Update status
if (isset($_GET["status"]) && isset($_GET["id"])) {
    $status = getSafe($conn, $_GET["status"]);
    $id = getSafe($conn, $_GET["id"]);
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id'");

    if (mysqli_error($conn)) {
        die("Status Update Error: " . mysqli_error($conn));
    }
}

// Delete
if (isset($_POST["btn_del"])) {
    $id = getSafe($conn, $_POST["del_id"]);
    mysqli_query($conn, "DELETE FROM orders WHERE id='$id'");

    if (mysqli_error($conn)) {
        die("Delete Error: " . mysqli_error($conn));
    }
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

                                <table class="table table-hover table-striped table-bordered text-center text-capitalize">
                                    <thead class="fw-bold text-uppercase text-white bg-primary">
                                        <tr>
                                            <th>#Sr</th>
                                            <th>ID</th>
                                            <th>User Name</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Country</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Message</th>
                                            <th>Product Name</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Payment</th>
                                            <th>Image</th>
                                            <th>Ordered AT</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php 
                                        // MAIN QUERY
                                        $sql = "SELECT * FROM orders ORDER BY id DESC";
                                        $res = mysqli_query($conn, $sql);
                                        if (mysqli_num_rows($res) > 0) {
                                            $sr = 1;

                                            while ($row = mysqli_fetch_assoc($res)) {

                                                // Fetch product name
                                                $product_id = $row["product_id"];
                                                $product_name = "Unknown Product";

                                                $productQuery = "SELECT title FROM products WHERE id='$product_id' LIMIT 1";
                                                $respat = mysqli_query($conn, $productQuery);

                                                if ($respat && mysqli_num_rows($respat) > 0) {
                                                    $rowpat = mysqli_fetch_assoc($respat);
                                                    $product_name = $rowpat['title'];
                                                }
                                        ?>

                                        <tr>
                                            <td><?php echo $sr++; ?></td>
                                            <td><?php echo $row["id"]; ?></td>
                                            <td><?php echo $row["name"]; ?></td>
                                            <td><?php echo $row["address"]; ?></td>
                                            <td><?php echo $row["city"]; ?></td>
                                            <td><?php echo $row["country"]; ?></td>
                                            <td><?php echo $row["mobile"]; ?></td>
                                            <td><?php echo $row["email"]; ?></td>
                                            <td><?php echo $row["msg"]; ?></td>

                                            <td><?php echo $product_name; ?></td>

                                            <td><?php echo $row["qty"]; ?></td>
                                            <td><?php echo $row["total"]; ?></td>
                                            <td><?php echo $row["payment_status"]; ?></td>

                                            <td>
                                                <?php 
                                                $img_path = "../assets/payment_proof/" . $row["image"];

                                                if (!empty($row["image"]) && file_exists($img_path)) { ?>
                                                    <img src="<?php echo $img_path; ?>" width="70" height="70" style="object-fit:cover; border-radius:8px;">
                                                <?php } else { ?>
                                                    <span class="text-muted">No Image</span>
                                                <?php } ?>
                                            </td>

                                            <td><?php echo $row["created_at"]; ?></td>

                                            <td>
                                                <?php 
                                                if ($row["status"] == 1) {
                                                    echo '<a href="?status=0&id=' . $row["id"] . '" class="btn btn-sm btn-success">Active</a>';
                                                } else {
                                                    echo '<a href="?status=1&id=' . $row["id"] . '" class="btn btn-sm btn-warning">Inactive</a>';
                                                }
                                                ?>
                                            </td>

                                            <td>
                                                <form action="" method="post">
                                                    <input type="hidden" name="del_id" value="<?php echo $row["id"]; ?>">
                                                    <button class="btn btn-sm btn-danger" name="btn_del" onclick="return confirm('Are you sure you want to delete this order?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>

                                        </tr>

                                        <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="17">No orders found.</td></tr>';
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
