<?php
require_once("./assets/inc/top.php");
if (empty($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<body>

<?php
require_once("./assets/inc/spinner.php");
require_once("./assets/inc/nav.php");
require_once("./assets/inc/single-header.php");
?>

<section class="pc-container">
    <div class="pc-content">

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="mb-5">Orders Detail</h1>

                        <form id="validate-me" class="row" action="" method="post" enctype="multipart/form-data">
                        
 <?php 
$sql = "SELECT * FROM orders ORDER BY id DESC"; 
$res = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($res); // FETCHING ROW
?>
                            <div class="col-lg-2 col-md-3 mb-2">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" value="<?php echo $row["name"]; ?>">
                            </div>

                            <div class="col-lg-2 col-md-3 mb-2">
                                <label for="email">Email</label>
                                <input type="text" name="email" id="email" class="form-control" value="<?php echo $row["email"]; ?>">
                            </div>

                            <div class="col-lg-2 col-md-3 mb-2">
                                <label for="mobile">Phone Number</label>
                                <input type="number" name="mobile" id="mobile" class="form-control" value="<?php echo $row["mobile"]; ?>">
                            </div>
                            <div class="col-lg-3 col-md-4 mb-2">
                                <textarea name="address" id="address" class="form-control" placeholder="Address"><?php echo $row["address"]; ?></textarea>
                            </div>

                            <div class="col-lg-12 mt-3">
                                <button class="btn btn-primary" type="submit" name="btn_submit">Update</button>
                            </div>
                        </form>
                    </div>

                    <div class="card-body">
                        <div class="dt-responsive table-responsive">
                            <table class="table table-hover table-striped table-bordered text-center text-capitalize">
                                <thead class="fw-bold text-uppercase text-white bg-primary">
                                    <tr>
                                        <th>#Sr</th>
                                        <th>Title</th>
                                        <th>Total</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th>Ordered At</th>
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
                                     <td><?php echo $product_name; ?></td>
                                      <td><?php echo $row["total"]; ?></td>
                                          <td><?php echo $row["qty"]; ?></td>
                                          <td>
                                         <?php 
                                                if ($row["status"] == 1) {
                                                    echo "On the way";
                                                } else {
                                                    echo "Pending";
                                                }
                                                ?>
                                                </td>
                                       <td><?php echo $row["created_at"]; ?></td>
                                        <td>
                                                <a href="delete_order.php?id=' . $orderRow['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>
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
require_once("./assets/inc/footer.php");
require_once("./assets/inc/copyrights.php");
require_once("./assets/inc/bottom.php");
?>
